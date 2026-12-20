<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\User;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private const TEST_WEBHOOK_SECRET = 'test-rapiin-hmac-secret-2026';

    private const TEST_MIDTRANS_SERVER_KEY = 'SB-Mid-server-TestKeyForUnitTesting';

    private User $customer;

    private User $otherCustomer;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceCatalogSeeder::class);

        config()->set('services.payment.driver', 'sandbox');
        config()->set('services.payment.webhook_secret', self::TEST_WEBHOOK_SECRET);
        config()->set('services.midtrans.server_key', '');
        config()->set('services.midtrans.is_production', false);

        $this->customer = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti.payment@example.com',
            'phone' => '081234500001',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->otherCustomer = User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi.payment@example.com',
            'phone' => '081234500002',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $package = ServicePackage::where('slug', 'reguler')->firstOrFail();
        $cuciPiring = ServiceAddon::where('slug', 'cuci-piring-alat-dapur')->firstOrFail();

        $this->booking = Booking::create([
            'booking_code' => 'RPI-20261203-0042',
            'customer_id' => $this->customer->id,
            'mitra_id' => null,
            'service_package_id' => $package->id,
            'room_count' => 2,
            'area_sqm' => 45,
            'addon_ids' => [$cuciPiring->id],
            'scheduled_date' => Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d'),
            'scheduled_time' => '10:00',
            'latitude' => -6.2088123,
            'longitude' => 106.8456789,
            'address' => 'Jl. Karet Pedurenan No. 12, Setiabudi, Jakarta Selatan',
            'address_notes' => 'Kos Lavender House Kamar 104',
            'total_price' => 202500,
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
        ]);
    }

    /**
     * Send a properly HMAC-SHA256 signed sandbox webhook request.
     *
     * @param  array<string, mixed>  $payload
     */
    private function postSignedSandboxWebhook(array $payload)
    {
        $rawJson = json_encode($payload, JSON_THROW_ON_ERROR);
        $sig = 'sha256='.hash_hmac('sha256', $rawJson, self::TEST_WEBHOOK_SECRET);

        return $this->call(
            'POST',
            '/api/payments/webhook',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_WEBHOOK_SIGNATURE' => $sig,
            ],
            $rawJson
        );
    }

    public function test_customer_can_create_qris_and_virtual_account_payments(): void
    {
        Sanctum::actingAs($this->customer);

        $qrisResponse = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ]);

        $qrisResponse->assertStatus(201)
            ->assertJsonPath('payment.method', Payment::METHOD_QRIS)
            ->assertJsonPath('payment.channel', 'QRIS')
            ->assertJsonPath('payment.amount', 202500)
            ->assertJsonPath('payment.status', Payment::STATUS_PENDING);

        $firstPaymentId = $qrisResponse->json('payment.id');
        $this->assertNotEmpty($qrisResponse->json('payment.qris_payload'));
        $expiredAt = Carbon::parse($qrisResponse->json('payment.expired_at'));
        $diffSeconds = Carbon::now('Asia/Jakarta')->diffInSeconds($expiredAt, false);
        $this->assertGreaterThanOrEqual(14 * 60, $diffSeconds);
        $this->assertLessThanOrEqual(15 * 60 + 5, $diffSeconds);

        // Switching to Virtual Account BCA expires previous pending QRIS payment
        $vaResponse = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'va',
            'bank' => 'BCA',
        ]);

        $vaResponse->assertStatus(201)
            ->assertJsonPath('payment.method', Payment::METHOD_VA)
            ->assertJsonPath('payment.channel', 'BCA')
            ->assertJsonPath('payment.amount', 202500)
            ->assertJsonPath('payment.status', Payment::STATUS_PENDING);

        $this->assertNotEmpty($vaResponse->json('payment.va_number'));
        $this->assertDatabaseHas('payments', [
            'id' => $firstPaymentId,
            'status' => Payment::STATUS_EXPIRED,
        ]);
    }

    public function test_payment_creation_validates_ownership_and_payload(): void
    {
        // Guest cannot create payment
        $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(401);

        // Other customer gets 403
        Sanctum::actingAs($this->otherCustomer);
        $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(403);

        // Owner with missing bank for VA gets 422
        Sanctum::actingAs($this->customer);
        $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'va',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['bank']);
    }

    public function test_unsigned_or_forged_webhook_is_rejected_with_403(): void
    {
        Sanctum::actingAs($this->customer);

        $createRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(201);

        $paymentCode = $createRes->json('payment.payment_code');

        // Unsigned request must be rejected (SEC-01)
        $this->postJson('/api/payments/webhook', [
            'payment_code' => $paymentCode,
            'status' => 'paid',
            'paid_amount' => 202500,
        ])->assertStatus(403);

        // Forged HMAC signature must be rejected
        $this->withHeaders(['X-Webhook-Signature' => 'sha256=deadbeef'])
            ->postJson('/api/payments/webhook', [
                'payment_code' => $paymentCode,
                'status' => 'paid',
                'paid_amount' => 202500,
            ])->assertStatus(403);

        // Payment must still be pending in DB
        $this->assertDatabaseHas('payments', [
            'payment_code' => $paymentCode,
            'status' => Payment::STATUS_PENDING,
        ]);
    }

    public function test_sandbox_webhook_paid_updates_payment_invoice_and_booking_status(): void
    {
        Sanctum::actingAs($this->customer);

        $createRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(201);

        $paymentId = $createRes->json('payment.id');
        $paymentCode = $createRes->json('payment.payment_code');

        // Poll before payment -> pending
        $this->getJson("/api/payments/{$paymentId}")
            ->assertStatus(200)
            ->assertJsonPath('payment.status', Payment::STATUS_PENDING)
            ->assertJsonPath('redirect_to', null);

        // Mismatched amount is rejected with 422
        $this->postSignedSandboxWebhook([
            'payment_code' => $paymentCode,
            'status' => 'paid',
            'paid_amount' => 1000,
        ])->assertStatus(422);

        // Fire properly signed webhook paid
        $webhookRes = $this->postSignedSandboxWebhook([
            'payment_code' => $paymentCode,
            'status' => 'paid',
            'paid_amount' => 202500,
        ]);

        $webhookRes->assertStatus(200)
            ->assertJsonPath('payment.status', Payment::STATUS_PAID)
            ->assertJsonPath('booking.status', Booking::STATUS_MENCARI_MITRA)
            ->assertJsonPath('invoice_url', "/customer/invoice/{$this->booking->id}");

        $invoiceNumber = $webhookRes->json('payment.invoice_number');
        $this->assertMatchesRegularExpression('/^INV-\d{8}-/', $invoiceNumber);

        $this->assertDatabaseHas('payments', [
            'id' => $paymentId,
            'status' => Payment::STATUS_PAID,
            'invoice_number' => $invoiceNumber,
        ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $this->booking->id,
            'status' => Booking::STATUS_MENCARI_MITRA,
        ]);

        // Polling after webhook returns paid + invoice redirect
        $this->getJson("/api/payments/{$paymentId}")
            ->assertStatus(200)
            ->assertJsonPath('payment.status', Payment::STATUS_PAID)
            ->assertJsonPath('booking.status', Booking::STATUS_MENCARI_MITRA)
            ->assertJsonPath('redirect_to', "/customer/invoice/{$this->booking->id}");

        // Idempotent duplicate signed webhook remains 200
        $this->postSignedSandboxWebhook([
            'payment_code' => $paymentCode,
            'status' => 'paid',
            'paid_amount' => 202500,
        ])->assertStatus(200)
            ->assertJsonPath('payment.invoice_number', $invoiceNumber);
    }

    public function test_sandbox_webhook_expired_marks_payment_expired_and_blocks_later_paid(): void
    {
        Sanctum::actingAs($this->customer);

        $createRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'va',
            'bank' => 'Mandiri',
        ])->assertStatus(201);

        $paymentCode = $createRes->json('payment.payment_code');

        $this->postSignedSandboxWebhook([
            'payment_code' => $paymentCode,
            'status' => 'expired',
        ])->assertStatus(200)
            ->assertJsonPath('payment.status', Payment::STATUS_EXPIRED)
            ->assertJsonPath('booking.status', Booking::STATUS_MENUNGGU_PEMBAYARAN);

        $this->postSignedSandboxWebhook([
            'payment_code' => $paymentCode,
            'status' => 'paid',
            'paid_amount' => 202500,
        ])->assertStatus(422);
    }

    public function test_local_sandbox_simulate_endpoint_enforces_ownership_and_driver(): void
    {
        Sanctum::actingAs($this->customer);

        $createRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(201);

        $paymentId = $createRes->json('payment.id');

        // Other customer is rejected
        Sanctum::actingAs($this->otherCustomer);
        $this->postJson("/api/payments/{$paymentId}/simulate", ['status' => 'paid'])
            ->assertStatus(403);

        // When Midtrans driver is enabled, simulate endpoint is disabled
        config()->set('services.payment.driver', 'midtrans');
        config()->set('services.midtrans.server_key', self::TEST_MIDTRANS_SERVER_KEY);
        Sanctum::actingAs($this->customer);
        $this->postJson("/api/payments/{$paymentId}/simulate", ['status' => 'paid'])
            ->assertStatus(403);

        // Back to sandbox driver: owner can simulate in local/testing
        config()->set('services.payment.driver', 'sandbox');
        $this->postJson("/api/payments/{$paymentId}/simulate", ['status' => 'paid'])
            ->assertStatus(200)
            ->assertJsonPath('payment.status', Payment::STATUS_PAID)
            ->assertJsonPath('booking.status', Booking::STATUS_MENCARI_MITRA);
    }

    public function test_midtrans_core_api_charge_webhook_signature_and_status_sync(): void
    {
        config()->set('services.payment.driver', 'midtrans');
        config()->set('services.midtrans.server_key', self::TEST_MIDTRANS_SERVER_KEY);
        config()->set('services.midtrans.is_production', false);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::sequence()
                ->push([
                    'status_code' => '201',
                    'status_message' => 'QRIS transaction is created',
                    'transaction_id' => 'mid-tx-qris-001',
                    'expiry_time' => Carbon::now('Asia/Jakarta')->addMinutes(15)->format('Y-m-d H:i:s'),
                    'actions' => [
                        [
                            'name' => 'generate-qr-code',
                            'method' => 'GET',
                            'url' => 'https://api.sandbox.midtrans.com/v2/qris/mid-tx-qris-001/qr-code',
                        ],
                    ],
                ], 200)
                ->push([
                    'status_code' => '201',
                    'status_message' => 'Mandiri bill transaction is created',
                    'transaction_id' => 'mid-tx-mandiri-002',
                    'biller_code' => '70012',
                    'bill_key' => '998877665544',
                    'expiry_time' => Carbon::now('Asia/Jakarta')->addMinutes(15)->format('Y-m-d H:i:s'),
                ], 200),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '200',
                'transaction_id' => 'mid-tx-mandiri-002',
                'transaction_status' => 'settlement',
                'gross_amount' => '202500.00',
            ], 200),
        ]);

        Sanctum::actingAs($this->customer);

        // 1. Charge QRIS via Midtrans Core API
        $qrisRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(201)
            ->assertJsonPath('gateway', 'midtrans_sandbox')
            ->assertJsonPath('payment.qris_image_url', 'https://api.sandbox.midtrans.com/v2/qris/mid-tx-qris-001/qr-code')
            ->assertJsonPath('payment.external_reference', 'mid-tx-qris-001');

        $qrisCode = $qrisRes->json('payment.payment_code');

        // 2. Midtrans webhook with INVALID signature_key -> 403
        $this->postJson('/api/payments/webhook', [
            'order_id' => $qrisCode,
            'status_code' => '200',
            'gross_amount' => '202500.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-sha512-signature',
        ])->assertStatus(403);

        // 3. Midtrans webhook with VALID SHA-512 signature_key but WRONG gross_amount -> 422
        $wrongAmountSig = hash('sha512', $qrisCode.'200'.'1000.00'.self::TEST_MIDTRANS_SERVER_KEY);
        $this->postJson('/api/payments/webhook', [
            'order_id' => $qrisCode,
            'status_code' => '200',
            'gross_amount' => '1000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $wrongAmountSig,
        ])->assertStatus(422);

        // 4. Charge Mandiri VA (echannel) & verify active status sync on GET /api/payments/{id}
        $vaRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'va',
            'bank' => 'Mandiri',
        ])->assertStatus(201)
            ->assertJsonPath('payment.channel', 'Mandiri')
            ->assertJsonPath('payment.va_number', '70012 - 998877665544');

        $vaPaymentId = $vaRes->json('payment.id');
        $this->getJson("/api/payments/{$vaPaymentId}")
            ->assertStatus(200)
            ->assertJsonPath('payment.status', Payment::STATUS_PAID)
            ->assertJsonPath('booking.status', Booking::STATUS_MENCARI_MITRA);
    }

    public function test_midtrans_valid_sha512_webhook_marks_payment_paid_and_generates_invoice(): void
    {
        config()->set('services.payment.driver', 'midtrans');
        config()->set('services.midtrans.server_key', self::TEST_MIDTRANS_SERVER_KEY);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'mid-tx-bca-003',
                'va_numbers' => [['bank' => 'bca', 'va_number' => '12345678901']],
                'expiry_time' => Carbon::now('Asia/Jakarta')->addMinutes(15)->format('Y-m-d H:i:s'),
            ], 200),
        ]);

        Sanctum::actingAs($this->customer);

        $vaRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'va',
            'bank' => 'BCA',
        ])->assertStatus(201)
            ->assertJsonPath('payment.va_number', '12345678901');

        $paymentCode = $vaRes->json('payment.payment_code');
        $validSig = hash('sha512', $paymentCode.'200'.'202500.00'.self::TEST_MIDTRANS_SERVER_KEY);

        $this->postJson('/api/payments/webhook', [
            'order_id' => $paymentCode,
            'status_code' => '200',
            'gross_amount' => '202500.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'mid-tx-bca-003',
            'signature_key' => $validSig,
        ])->assertStatus(200)
            ->assertJsonPath('payment.status', Payment::STATUS_PAID)
            ->assertJsonPath('booking.status', Booking::STATUS_MENCARI_MITRA);
    }

    public function test_customer_pembayaran_and_invoice_views_render_full_sb05_screens(): void
    {
        Sanctum::actingAs($this->customer);

        $createRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(201);

        $paymentCode = $createRes->json('payment.payment_code');

        // Payment page renders full design-stitch/customer-pembayaran UI (not SB-04 placeholder)
        $this->get("/customer/pembayaran/{$this->booking->id}")
            ->assertStatus(200)
            ->assertDontSee('Halaman placeholder pembayaran')
            ->assertSee('Pilih Metode Pembayaran')
            ->assertSee('Instruksi &amp; Kode Pembayaran', false)
            ->assertSee('Simulasi Bayar Sukses')
            ->assertSee('Simulasi Kadaluarsa')
            ->assertSee('Cek Status Pembayaran')
            ->assertSee('RPI-20261203-0042')
            ->assertSee('Rp 202.500');

        // Mark paid via properly signed webhook
        $webhookRes = $this->postSignedSandboxWebhook([
            'payment_code' => $paymentCode,
            'status' => 'paid',
            'paid_amount' => 202500,
        ])->assertStatus(200);

        $invoiceNumber = $webhookRes->json('payment.invoice_number');

        // Invoice page renders full design-stitch/customer-invoice UI with live DB values
        $this->get("/customer/invoice/{$this->booking->id}")
            ->assertStatus(200)
            ->assertSee('Invoice Pembayaran')
            ->assertSee('Pembayaran Berhasil!')
            ->assertSee('Status: Mencari Clean Hero')
            ->assertSee($invoiceNumber)
            ->assertSee('RPI-20261203-0042')
            ->assertSee('QRIS (Terverifikasi Otomatis)')
            ->assertSee('Rp 202.500')
            ->assertSee('Pantau Status Pesanan')
            ->assertSee('Unduh / Cetak Invoice');
    }

    public function test_unauthenticated_and_other_customer_cannot_leak_booking_data_on_payment_or_invoice_views(): void
    {
        Sanctum::actingAs($this->customer);
        $createRes = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'va',
            'bank' => 'BCA',
        ])->assertStatus(201);

        $paymentCode = $createRes->json('payment.payment_code');
        $vaNumber = $createRes->json('payment.va_number');

        $webhookRes = $this->postSignedSandboxWebhook([
            'payment_code' => $paymentCode,
            'status' => 'paid',
            'paid_amount' => 202500,
        ])->assertStatus(200);
        $invoiceNumber = $webhookRes->json('payment.invoice_number');

        // Clear authentication (guest visitor)
        auth()->forgetGuards();
        $this->app['auth']->forgetGuards();

        foreach ([
            "/customer/pembayaran/{$this->booking->id}",
            "/customer/invoice/{$this->booking->id}",
            "/desktop/customer/pembayaran/{$this->booking->id}",
            "/desktop/customer/invoice/{$this->booking->id}",
        ] as $url) {
            $res = $this->get($url);
            $res->assertStatus(200)
                ->assertDontSee('RPI-20261203-0042')
                ->assertDontSee('Jl. Karet Pedurenan')
                ->assertDontSee('Kos Lavender House')
                ->assertDontSee('-6.2088123')
                ->assertDontSee($vaNumber)
                ->assertDontSee($invoiceNumber);
        }

        // Another authenticated customer must receive HTTP 403
        $this->actingAs($this->otherCustomer);
        $this->get("/customer/pembayaran/{$this->booking->id}")->assertStatus(403);
        $this->get("/customer/invoice/{$this->booking->id}")->assertStatus(403);
        $this->get("/desktop/customer/pembayaran/{$this->booking->id}")->assertStatus(403);
        $this->get("/desktop/customer/invoice/{$this->booking->id}")->assertStatus(403);
    }

    public function test_midtrans_production_mode_hits_live_endpoint_appends_webhook_and_hides_simulator(): void
    {
        $prodServerKey = 'Mid-server-LiveProdKeyForTesting12345';
        config()->set('app.url', 'https://rapi-in.biz.id');
        config()->set('services.payment.driver', 'midtrans');
        config()->set('services.midtrans.server_key', $prodServerKey);
        config()->set('services.midtrans.is_production', true);

        Http::fake([
            'https://api.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'status_message' => 'QRIS transaction is created',
                'transaction_id' => 'mid-prod-tx-999',
                'transaction_status' => 'pending',
                'expiry_time' => Carbon::now('Asia/Jakarta')->addMinutes(15)->format('Y-m-d H:i:s'),
                'actions' => [
                    [
                        'name' => 'generate-qr-code',
                        'method' => 'GET',
                        'url' => 'https://api.midtrans.com/v2/qris/mid-prod-tx-999/qr-code',
                    ],
                ],
            ], 201),
        ]);

        Sanctum::actingAs($this->customer);

        $res = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(201)
            ->assertJsonPath('gateway', 'midtrans_production')
            ->assertJsonPath('payment.qris_image_url', 'https://api.midtrans.com/v2/qris/mid-prod-tx-999/qr-code');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.midtrans.com/v2/charge'
                && $request->hasHeader('X-Append-Notification', 'https://rapi-in.biz.id/api/payments/webhook');
        });

        // Simulate endpoint must remain strictly blocked in production Midtrans mode
        $paymentId = $res->json('payment.id');
        $this->postJson("/api/payments/{$paymentId}/simulate", ['status' => 'paid'])
            ->assertStatus(403);

        // Payment pages must NEVER render simulator buttons or links in production Midtrans mode
        $this->actingAs($this->customer);
        $this->get("/customer/pembayaran/{$this->booking->id}")
            ->assertOk()
            ->assertDontSee('simulator.sandbox.midtrans.com')
            ->assertDontSee('Simulasi Bayar Sukses')
            ->assertDontSee('NMID: ID1026000012345');

        $this->get("/desktop/customer/pembayaran/{$this->booking->id}")
            ->assertOk()
            ->assertDontSee('simulator.sandbox.midtrans.com')
            ->assertDontSee('Simulasi Bayar Sukses')
            ->assertSee('Midtrans Payment Gateway');
    }

    public function test_midtrans_driver_without_server_key_returns_503_instead_of_fake_sandbox_code(): void
    {
        config()->set('services.payment.driver', 'midtrans');
        config()->set('services.midtrans.server_key', '');
        config()->set('services.midtrans.is_production', true);

        Sanctum::actingAs($this->customer);

        $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'qris',
        ])->assertStatus(503);
    }

    public function test_midtrans_snap_transaction_returns_official_popup_token_and_settles_with_channel(): void
    {
        config()->set('app.url', 'https://rapi-in.biz.id');
        config()->set('services.payment.driver', 'midtrans');
        config()->set('services.midtrans.client_key', 'SB-Mid-client-SnapTest123');
        config()->set('services.midtrans.server_key', self::TEST_MIDTRANS_SERVER_KEY);
        config()->set('services.midtrans.is_production', false);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-abc-123456',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-abc-123456',
            ], 201),
        ]);

        Sanctum::actingAs($this->customer);

        $res = $this->postJson("/api/bookings/{$this->booking->id}/payments", [
            'method' => 'snap',
        ])->assertStatus(201)
            ->assertJsonPath('snap_token', 'snap-token-abc-123456')
            ->assertJsonPath('snap_redirect_url', 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-abc-123456')
            ->assertJsonPath('payment.method', Payment::METHOD_SNAP)
            ->assertJsonPath('payment.snap_token', 'snap-token-abc-123456');

        $paymentCode = $res->json('payment.payment_code');

        // Payment views embed official Midtrans Snap JS and never display simulator banners
        $this->actingAs($this->customer);
        $this->get("/customer/pembayaran/{$this->booking->id}")
            ->assertOk()
            ->assertSee('https://app.sandbox.midtrans.com/snap/snap.js')
            ->assertSee('Bayar Sekarang via Midtrans')
            ->assertDontSee('Midtrans Sandbox Simulator');

        $this->get("/desktop/customer/pembayaran/{$this->booking->id}")
            ->assertOk()
            ->assertSee('https://app.sandbox.midtrans.com/snap/snap.js')
            ->assertSee('Bayar Sekarang via Midtrans')
            ->assertDontSee('Midtrans Sandbox Simulator');

        // Webhook settlement updates channel from 'Midtrans Snap' to the chosen channel (e.g., BCA VA)
        $sig = hash('sha512', $paymentCode.'200'.'202500.00'.self::TEST_MIDTRANS_SERVER_KEY);
        $this->postJson('/api/payments/webhook', [
            'order_id' => $paymentCode,
            'status_code' => '200',
            'gross_amount' => '202500.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'va_numbers' => [['bank' => 'bca', 'va_number' => '1234567890']],
            'transaction_id' => 'mid-snap-settled-1',
            'signature_key' => $sig,
        ])->assertOk()
            ->assertJsonPath('payment.status', Payment::STATUS_PAID)
            ->assertJsonPath('payment.channel', 'BCA VA');
    }
}
