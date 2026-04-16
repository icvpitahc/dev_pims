<?php

namespace App\Http\Livewire\Pages;

use Livewire\Component;
use Livewire\WithFileUploads;

class QrCodeGenerator extends Component
{
    use WithFileUploads;

    // Input data
    public $qrText = '';
    public $qrType = 'text';

    // Design options
    public $size = 300;
    public $foregroundColor = '#000000';
    public $backgroundColor = '#ffffff';
    public $errorCorrectionLevel = 'M';
    public $margin = 4;

    // Logo options
    public $logo;
    public $logoSize = 20; // Default20% for optimal readability
    public $logoUrl = null;
    public $logoBorderEnabled = true;
    public $logoBorderColor = '#000000';
    public $logoBorderWidth = 2;
    public $logoBorderRadius = 4;

    // QR Border options
    public $qrBorderEnabled = false;
    public $qrBorderColor = '#000000';
    public $qrBorderWidth = 4;
    public $qrBorderRadius = 8;

    // Dot style
    public $dotStyle = 'square';

    // QR Code data URL
    public $qrCodeData = null;

    // Available options
    public $qrTypes = [
        'text' => 'Plain Text',
        'url' => 'URL/Link',
        'email' => 'Email Address',
        'phone' => 'Phone Number',
        'sms' => 'SMS',
        'vcard' => 'Contact (vCard)',
        'wifi' => 'WiFi Network',
    ];

    public $errorCorrectionLevels = [
        'L' => 'Low (7%)',
        'M' => 'Medium (15%)',
        'Q' => 'Quartile (25%)',
        'H' => 'High (30%)',
    ];

    public $dotStyles = [
        'square' => 'Square',
        'rounded' => 'Rounded',
        'dots' => 'Dots',
    ];

    // vCard fields
    public $vcardName = '';
    public $vcardPhone = '';
    public $vcardEmail = '';
    public $vcardOrganization = '';
    public $vcardTitle = '';
    public $vcardAddress = '';

    // WiFi fields
    public $wifiSsid = '';
    public $wifiPassword = '';
    public $wifiEncryption = 'WPA';
    public $wifiHidden = false;

    protected function rules(): array
    {
        return [
            'logo' => 'nullable|image|max:1024', // Max 1MB
        ];
    }

    public function mount()
    {
        $this->updateQrCodeData();
    }

    public function updatedQrText()
    {
        $this->updateQrCodeData();
    }

    public function updatedQrType()
    {
        $this->updateQrCodeData();
    }

    public function updatedVcardName()
    {
        $this->updateQrCodeData();
    }

    public function updatedVcardPhone()
    {
        $this->updateQrCodeData();
    }

    public function updatedVcardEmail()
    {
        $this->updateQrCodeData();
    }

    public function updatedVcardOrganization()
    {
        $this->updateQrCodeData();
    }

    public function updatedVcardTitle()
    {
        $this->updateQrCodeData();
    }

    public function updatedVcardAddress()
    {
        $this->updateQrCodeData();
    }

    public function updatedWifiSsid()
    {
        $this->updateQrCodeData();
    }

    public function updatedWifiPassword()
    {
        $this->updateQrCodeData();
    }

    public function updatedWifiEncryption()
    {
        $this->updateQrCodeData();
    }

    public function updatedWifiHidden()
    {
        $this->updateQrCodeData();
    }

    public function updatedLogo()
    {
        $this->validateOnly('logo');
        if ($this->logo) {
            $this->logoUrl = $this->logo->temporaryUrl();
            // When logo is added, automatically set error correction to High
            // and limit logo size to ensure QR code remains readable
            $this->errorCorrectionLevel = 'H';
            if ($this->logoSize > 30) {
                $this->logoSize = 30;
            }
        } else {
            $this->logoUrl = null;
        }
    }

    public function updatedLogoSize()
    {
        // Ensure logo size doesn't exceed 30% for readability
        if ($this->logo && $this->logoSize > 30) {
            $this->logoSize = 30;
        }
    }

    public function updatedErrorCorrectionLevel()
    {
        // If logo is present and user tries to lower error correction, keep it at H
        if ($this->logo && $this->errorCorrectionLevel !== 'H') {
            $this->errorCorrectionLevel = 'H';
        }
    }

    public function updateQrCodeData()
    {
        $content = $this->getQrContent();
        $this->qrCodeData = $content;
    }

    private function getQrContent()
    {
        switch ($this->qrType) {
            case 'url':
                return $this->qrText;
            case 'email':
                return $this->qrText ? 'mailto:' . $this->qrText : '';
            case 'phone':
                return $this->qrText ? 'tel:' . $this->qrText : '';
            case 'sms':
                return $this->qrText ? 'sms:' . $this->qrText : '';
            case 'vcard':
                return $this->generateVCard();
            case 'wifi':
                return $this->generateWifiString();
            default:
                return $this->qrText;
        }
    }

    private function generateVCard()
    {
        if (empty($this->vcardName)) {
            return '';
        }

        $vcard = "BEGIN:VCARD\n";
        $vcard .= "VERSION:3.0\n";
        $vcard .= "N:{$this->vcardName}\n";
        $vcard .= "FN:{$this->vcardName}\n";
        if ($this->vcardPhone) $vcard .= "TEL:{$this->vcardPhone}\n";
        if ($this->vcardEmail) $vcard .= "EMAIL:{$this->vcardEmail}\n";
        if ($this->vcardOrganization) $vcard .= "ORG:{$this->vcardOrganization}\n";
        if ($this->vcardTitle) $vcard .= "TITLE:{$this->vcardTitle}\n";
        if ($this->vcardAddress) $vcard .= "ADR:;;{$this->vcardAddress};;;;\n";
        $vcard .= "END:VCARD";
        return $vcard;
    }

    private function generateWifiString()
    {
        if (empty($this->wifiSsid)) {
            return '';
        }

        $wifi = "WIFI:T:{$this->wifiEncryption};";
        $wifi .= "S:{$this->wifiSsid};";
        $wifi .= "P:{$this->wifiPassword};";
        if ($this->wifiHidden) $wifi .= "H:true;";
        $wifi .= ";";
        return $wifi;
    }

    public function resetForm()
    {
        $this->qrText = '';
        $this->qrType = 'text';
        $this->size = 300;
        $this->foregroundColor = '#000000';
        $this->backgroundColor = '#ffffff';
        $this->errorCorrectionLevel = 'M';
        $this->margin = 4;
        $this->logo = null;
        $this->logoUrl = null;
        $this->logoSize = 20; // Default to20% for better readability
        $this->logoBorderEnabled = true;
        $this->logoBorderColor = '#000000';
        $this->logoBorderWidth = 2;
        $this->logoBorderRadius = 4;
        $this->qrBorderEnabled = false;
        $this->qrBorderColor = '#000000';
        $this->qrBorderWidth = 4;
        $this->qrBorderRadius = 8;
        $this->dotStyle = 'square';
        $this->vcardName = '';
        $this->vcardPhone = '';
        $this->vcardEmail = '';
        $this->vcardOrganization = '';
        $this->vcardTitle = '';
        $this->vcardAddress = '';
        $this->wifiSsid = '';
        $this->wifiPassword = '';
        $this->wifiEncryption = 'WPA';
        $this->wifiHidden = false;
        $this->qrCodeData = null;
    }

    public function render()
    {
        return view('livewire.pages.qr-code-generator');
    }
}
