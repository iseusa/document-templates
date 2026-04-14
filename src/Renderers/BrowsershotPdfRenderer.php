<?php


namespace BWF\DocumentTemplates\Renderers;

use BWF\DocumentTemplates\Layouts\LayoutInterface;

class BrowsershotPdfRenderer extends PdfRenderer
{
    public function render(LayoutInterface $layout, $templates, $data, $filePath)
    {
        $browsershotClass = 'Spatie\\Browsershot\\Browsershot';

        if (!class_exists($browsershotClass)) {
            throw new \RuntimeException(
                'The Browsershot PDF renderer requires spatie/browsershot to be installed.'
            );
        }

        $browsershotClass::html($layout->render($templates, $data))
            ->showBackground()
            ->savePdf($filePath);

        return $filePath;
    }
}
