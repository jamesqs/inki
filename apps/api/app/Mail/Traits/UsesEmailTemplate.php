<?php

namespace App\Mail\Traits;

use App\Models\EmailTemplate;
use Illuminate\Mail\Mailables\Content;

trait UsesEmailTemplate
{
    private ?EmailTemplate $emailTemplate = null;

    /**
     * Load email template by key
     */
    protected function loadTemplate(string $key): void
    {
        $this->emailTemplate = EmailTemplate::getByKey($key);
    }

    /**
     * Get subject from template or use fallback
     */
    protected function getSubjectFromTemplate(string $fallback): string
    {
        if ($this->emailTemplate) {
            return $this->emailTemplate->renderSubject($this->getTemplateData());
        }

        return $fallback;
    }

    /**
     * Get content from template or use fallback view
     */
    protected function getContentFromTemplate(string $fallbackView, array $fallbackData = []): Content
    {
        if ($this->emailTemplate) {
            $renderedContent = $this->emailTemplate->render($this->getTemplateData());

            return new Content(
                htmlString: $renderedContent,
            );
        }

        // Fallback to view
        return new Content(
            view: $fallbackView,
            with: $fallbackData,
        );
    }

    /**
     * Get template data - must be implemented by the email class
     */
    abstract protected function getTemplateData(): array;
}
