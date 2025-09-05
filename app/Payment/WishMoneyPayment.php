<?php

namespace App\Payment;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class WishMoneyPayment
{
    protected $phoneNumber;
    protected $qrCodePath;
    
    public function __construct()
    {
        // Get Wish Money configuration from external_services table
        $wishMoneyConfig = DB::table('external_services')
            ->where('name', 'Wish Money')
            ->where('type', 'payment')
            ->first();
            
        if ($wishMoneyConfig) {
            $details = explode(';', $wishMoneyConfig->details);
            $keys = explode(',', $details[0]);
            $values = explode(',', $details[1]);
            
            $config = array_combine($keys, $values);
            $this->phoneNumber = $config['Phone Number'] ?? '';
        }
        
        $this->qrCodePath = 'whishmoney/';
    }
    
    /**
     * Generate QR code for Wish Money payment
     */
    public function generateQrCode($amount, $reference = null)
    {
        if (empty($this->phoneNumber)) {
            throw new \Exception('Wish Money phone number not configured');
        }
        
        // Create Wish Money payment URL format
        // Format: wishmoney://pay?phone=PHONE&amount=AMOUNT&reference=REFERENCE
        $paymentData = [
            'phone' => $this->phoneNumber,
            'amount' => number_format($amount, 2, '.', ''),
            'reference' => $reference ?: 'SALEPRO-' . date('YmdHis')
        ];
        
        $qrData = 'wishmoney://pay?' . http_build_query($paymentData);
        
        // Generate QR code
        $qrCodeFileName = 'wish_payment_' . time() . '_' . $reference . '.png';
        $qrCodePath = $this->qrCodePath . $qrCodeFileName;
        
        // Ensure directory exists
        if (!Storage::exists($this->qrCodePath)) {
            Storage::makeDirectory($this->qrCodePath);
        }
        
        // Generate QR code using SimpleSoftwareIO\QrCode
        QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->generate($qrData, storage_path('app/public/' . $qrCodePath));
        
        return [
            'qr_code_path' => $qrCodePath,
            'qr_code_url' => asset('storage/' . $qrCodePath),
            'payment_data' => $paymentData,
            'qr_data' => $qrData
        ];
    }
    
    /**
     * Process payment (for Wish Money, this is mainly QR code generation)
     */
    public function processPayment($amount, $reference = null, $customerData = [])
    {
        try {
            $qrData = $this->generateQrCode($amount, $reference);
            
            return [
                'status' => 'success',
                'message' => 'QR code generated successfully',
                'qr_code' => $qrData,
                'payment_method' => 'Wish Money',
                'amount' => $amount,
                'reference' => $reference
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Verify payment status (placeholder - would need Wish Money API integration)
     */
    public function verifyPayment($reference)
    {
        // This would typically call Wish Money API to verify payment
        // For now, return a placeholder response
        return [
            'status' => 'pending',
            'message' => 'Payment verification not implemented. Please confirm payment manually.',
            'reference' => $reference
        ];
    }
    
    /**
     * Get payment configuration
     */
    public function getConfig()
    {
        return [
            'phone_number' => $this->phoneNumber,
            'qr_code_path' => $this->qrCodePath
        ];
    }
    
    /**
     * Check if Wish Money is properly configured
     */
    public function isConfigured()
    {
        return !empty($this->phoneNumber);
    }
}
