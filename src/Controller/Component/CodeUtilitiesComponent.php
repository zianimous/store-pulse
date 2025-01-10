<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class CodeUtilitiesComponent extends Component
{
    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    /**
     * Generate an EAN-13 compliant barcode based on the product ID and random digits.
     *
     * @param int $productId The product ID
     * @return string
     */
    public function generateBarcode(int $productId): string
    {
        // Use the product ID as the first 6 digits (left-padded with zeros)
        $prefix = str_pad((string)$productId, 6, '0', STR_PAD_LEFT);

        // Generate 6 random digits
        $randomDigits = random_int(100000, 999999);

        // Combine the prefix and random digits to make the first 12 digits
        $barcodeWithoutChecksum = $prefix . $randomDigits;

        // Calculate the checksum digit
        $checksum = $this->calculateEan13Checksum($barcodeWithoutChecksum);

        // Return the full EAN-13 barcode
        return $barcodeWithoutChecksum . $checksum;
    }

    /**
     * Calculate the checksum digit for an EAN-13 barcode.
     *
     * @param string $barcodeWithoutChecksum The first 12 digits of the barcode
     * @return int The checksum digit
     */
    private function calculateEan13Checksum(string $barcodeWithoutChecksum): int
    {
        $sum = 0;
        $digits = str_split($barcodeWithoutChecksum);

        foreach ($digits as $index => $digit) {
            $digit = (int)$digit;
            // Multiply odd-indexed digits by 1, even-indexed digits by 3
            $sum += $digit * ($index % 2 === 0 ? 1 : 3);
        }

        // Calculate the checksum digit
        return (10 - ($sum % 10)) % 10;
    }

    /**
     * Add EAN-13 barcodes to all products without an existing barcode.
     *
     * @return int Number of products updated
     */
    public function addBarcodesToAllProducts(): int
    {
        $productsTable = TableRegistry::getTableLocator()->get('Products');

        // Query products without a barcode
        $productsWithoutBarcode = $productsTable->find()
            ->where(['ean_13 IS' => null]);

        $updatedCount = 0;

        // Assign EAN-13 barcodes to products
        foreach ($productsWithoutBarcode as $product) {
            $product->ean_13 = $this->generateBarcode($product->id);
            if ($productsTable->save($product)) {
                $updatedCount++;
            }
        }

        return $updatedCount;
    }

    /**
     * Generate barcode for the given barcode value.
     *
     * @param string $barcodeValue
     * @return string Path to the generated barcode image
     */
    public function generateBarcodeImage(string $barcodeValue): string
    {
        // You can use any barcode library or function to generate a barcode here
        // Assuming a barcode generation library that saves the barcode image to a temporary file
        $barcodeGenerator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        return $barcodeGenerator->getBarcode($barcodeValue, \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128);
    }


}
