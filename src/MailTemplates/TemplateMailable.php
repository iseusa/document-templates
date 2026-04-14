<?php

namespace BWF\DocumentTemplates\MailTemplates;

use BWF\DocumentTemplates\DocumentTemplates\DocumentTemplateFactory;
use BWF\DocumentTemplates\DocumentTemplates\DocumentTemplateModelInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TemplateMailable extends Mailable
{
    use Queueable, SerializesModels;

    /** @var MailTemplateInterface */
    public $mailTemplate;

    /** @var DocumentTemplateModelInterface */
    protected $mailTemplateModel;

    /** @var array */
    protected $templateData = [];


    /**
     * Create a new message instance.
     *
     * @param DocumentTemplateModelInterface $mailTemplateModel
     * @param array $templateData
     * @throws \Exception
     */
    public function __construct(DocumentTemplateModelInterface $mailTemplateModel, $templateData = [])
    {
        $this->mailTemplateModel = $mailTemplateModel;
        $this->templateData = $templateData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mailTemplate = $this->getMailTemplate();

        return $this->html($mailTemplate->render())
            ->subject($mailTemplate->renderSubject());
    }

    protected function getMailTemplate(): MailTemplateInterface
    {
        if ($this->mailTemplate instanceof MailTemplateInterface) {
            return $this->mailTemplate;
        }

        $this->mailTemplate = DocumentTemplateFactory::build($this->mailTemplateModel);

        foreach ($this->templateData as $name => $data) {
            $this->mailTemplate->addTemplateData($data, $name);
        }

        return $this->mailTemplate;
    }
}
