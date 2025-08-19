<?php

namespace App\Views;

class ViewRenderer
{
    private string $templatesPath;

    public function __construct(string $templatesPath)
    {
        $this->templatesPath = $templatesPath;
    }

    public function render(string $template, array $data): void
    {
        $templatePath = $this->templatesPath . '/' . $template;
        
        if (!file_exists($templatePath)) {
            throw new \RuntimeException("Template not found: {$templatePath}");
        }

        extract($data);
        include $templatePath;
    }
}
