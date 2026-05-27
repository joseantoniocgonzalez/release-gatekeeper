<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

final class View
{
    public function __construct(
        private readonly string $viewsPath,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = []): string
    {
        $templatePath = $this->viewsPath . '/' . $template . '.php';
        $layoutPath = $this->viewsPath . '/layout.php';

        if (!file_exists($templatePath)) {
            throw new RuntimeException("View not found: {$template}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $templatePath;
        $content = ob_get_clean();

        if ($content === false) {
            throw new RuntimeException('Could not render view content.');
        }

        ob_start();
        require $layoutPath;
        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException('Could not render layout.');
        }

        return $html;
    }
}
