<?php

namespace BWF\DocumentTemplates\Tests\MailTemplates;


use BWF\DocumentTemplates\Tests\DocumentTemplates\DemoDocumentTemplate;
use BWF\DocumentTemplates\Tests\DocumentTemplates\DemoDocumentTemplateModel;
use BWF\DocumentTemplates\Tests\TestCase;
use Illuminate\Foundation\Auth\User;
class QueueableTemplateTest extends TestCase
{
    /** @throws \Exception */
    private function makeSerializedMailable(): string
    {
        $documentTemplateData = [
            'name' => '',
            'document_class' => DemoMailTemplate::class,
            'layout' => 'TestLayout.html.twig',
            'subject' => 'Hello {{user.name}}'
        ];

        $documentTemplateModel = new DemoDocumentTemplateModel();
        $documentTemplateModel->fill($documentTemplateData);
        $documentTemplateModel->save();

        $user = new User();
        $user->email = 'test@email.com';
        $user->name = 'Test User';

        $mailable = new TestQueueableMail($documentTemplateModel, ['user' => $user]);

        return serialize($mailable);
    }


    /**
     * This simulates the queue boundary by building the message from a serialized payload.
     */
    public function testShouldRenderAfterSerializeAndUnserialize()
    {
        $mailable = unserialize($this->makeSerializedMailable());
        $this->assertEquals('Hello Test User', $mailable->build()->subject);

    }

}
