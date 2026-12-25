<?php
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\Printer;

class EscposImageTest extends PHPUnit\Framework\TestCase
{
    public function testQrCodeErrorCorrection()
    {
        // This payload fits in a version 1 QR code at level L, but not H.
        $content = str_repeat("a", 14);
        $low = EscposImage::fromQrCode($content, Printer::QR_ECLEVEL_L, 1);
        $high = EscposImage::fromQrCode($content, Printer::QR_ECLEVEL_H, 1);
        $this -> assertSame(29, $low -> getWidth());
        $this -> assertGreaterThan($low -> getWidth(), $high -> getWidth());
        $this -> assertSame($high -> getWidth(), $high -> getHeight());
    }

    public function testQrCodeInvalidSize()
    {
        $this -> expectException(InvalidArgumentException::class);
        EscposImage::fromQrCode("1234", Printer::QR_ECLEVEL_M, 17);
    }

    public function testQrCodeInvalidErrorCorrection()
    {
        $this -> expectException(InvalidArgumentException::class);
        EscposImage::fromQrCode("1234", 4);
    }

    public function testImageMissingException()
    {
        $this -> expectException(Exception::class);
        $img = EscposImage::load('not-a-real-file.png');
    }
    public function testImageNotSupportedException()
    {
        $this -> expectException(InvalidArgumentException::class);
        $img = EscposImage::load('/dev/null', false, array());
    }
}