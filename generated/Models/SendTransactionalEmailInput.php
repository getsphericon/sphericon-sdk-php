<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Send a single transactional email by rendering a referenced template.
*/
class SendTransactionalEmailInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SendTransactionalEmailInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setTrack(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendTransactionalEmailInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendTransactionalEmailInput {
        return new SendTransactionalEmailInput();
    }

    /**
     * Gets the attachments property value. Files sent with the email. They are not kept: the Message does not name them
     * @return array<EmailAttachmentInput>|null
    */
    public function getAttachments(): ?array {
        $val = $this->getBackingStore()->get('attachments');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, EmailAttachmentInput::class);
            /** @var array<EmailAttachmentInput>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'attachments'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the bcc property value. Addresses that get a copy no other recipient sees, under the rules of `cc`
     * @return array<string>|null
    */
    public function getBcc(): ?array {
        $val = $this->getBackingStore()->get('bcc');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'bcc'");
    }

    /**
     * Gets the cc property value. Addresses that get a copy and that every recipient sees. The Message is the destination'salone and names no copy. A copy to an address in Suppression is left out and the rest goes; asuppressed `destination` sends nothing to anyone. Copies cannot go with `track`, which could nottell who opened the email.
     * @return array<string>|null
    */
    public function getCc(): ?array {
        $val = $this->getBackingStore()->get('cc');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'cc'");
    }

    /**
     * Gets the destination property value. The destination email address
     * @return string|null
    */
    public function getDestination(): ?string {
        $val = $this->getBackingStore()->get('destination');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'destination'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([EmailAttachmentInput::class, 'createFromDiscriminatorValue'])),
            'bcc' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setBcc($val);
            },
            'cc' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCc($val);
            },
            'destination' => fn(ParseNode $n) => $o->setDestination($n->getStringValue()),
            'replyTo' => fn(ParseNode $n) => $o->setReplyTo($n->getStringValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'track' => fn(ParseNode $n) => $o->setTrack($n->getBooleanValue()),
            'variables' => fn(ParseNode $n) => $o->setVariables($n->getObjectValue([JsonObject::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the replyTo property value. Where a reply goes; left out, the Sending domain's default Reply-To
     * @return string|null
    */
    public function getReplyTo(): ?string {
        $val = $this->getBackingStore()->get('replyTo');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'replyTo'");
    }

    /**
     * Gets the templateId property value. The Template to render at send time (bound by reference, not copied)
     * @return string|null
    */
    public function getTemplateId(): ?string {
        $val = $this->getBackingStore()->get('templateId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'templateId'");
    }

    /**
     * Gets the track property value. Track opens and clicks of this message (default false). The email then carries an openpixel and its links are rewritten; it stays transactional: no unsubscribe link, the sameeligibility and Suppression. Events attach to the Contact the address resolves to, elseare kept by address.
     * @return bool|null
    */
    public function getTrack(): ?bool {
        $val = $this->getBackingStore()->get('track');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'track'");
    }

    /**
     * Gets the variables property value. Per-call variables merged into the template's subject and body (Liquid `{{ }}`)
     * @return JsonObject|null
    */
    public function getVariables(): ?JsonObject {
        $val = $this->getBackingStore()->get('variables');
        if (is_null($val) || $val instanceof JsonObject) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'variables'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeCollectionOfPrimitiveValues('bcc', $this->getBcc());
        $writer->writeCollectionOfPrimitiveValues('cc', $this->getCc());
        $writer->writeStringValue('destination', $this->getDestination());
        $writer->writeStringValue('replyTo', $this->getReplyTo());
        $writer->writeStringValue('templateId', $this->getTemplateId());
        $writer->writeBooleanValue('track', $this->getTrack());
        $writer->writeObjectValue('variables', $this->getVariables());
    }

    /**
     * Sets the attachments property value. Files sent with the email. They are not kept: the Message does not name them
     * @param array<EmailAttachmentInput>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->getBackingStore()->set('attachments', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the bcc property value. Addresses that get a copy no other recipient sees, under the rules of `cc`
     * @param array<string>|null $value Value to set for the bcc property.
    */
    public function setBcc(?array $value): void {
        $this->getBackingStore()->set('bcc', $value);
    }

    /**
     * Sets the cc property value. Addresses that get a copy and that every recipient sees. The Message is the destination'salone and names no copy. A copy to an address in Suppression is left out and the rest goes; asuppressed `destination` sends nothing to anyone. Copies cannot go with `track`, which could nottell who opened the email.
     * @param array<string>|null $value Value to set for the cc property.
    */
    public function setCc(?array $value): void {
        $this->getBackingStore()->set('cc', $value);
    }

    /**
     * Sets the destination property value. The destination email address
     * @param string|null $value Value to set for the destination property.
    */
    public function setDestination(?string $value): void {
        $this->getBackingStore()->set('destination', $value);
    }

    /**
     * Sets the replyTo property value. Where a reply goes; left out, the Sending domain's default Reply-To
     * @param string|null $value Value to set for the replyTo property.
    */
    public function setReplyTo(?string $value): void {
        $this->getBackingStore()->set('replyTo', $value);
    }

    /**
     * Sets the templateId property value. The Template to render at send time (bound by reference, not copied)
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->getBackingStore()->set('templateId', $value);
    }

    /**
     * Sets the track property value. Track opens and clicks of this message (default false). The email then carries an openpixel and its links are rewritten; it stays transactional: no unsubscribe link, the sameeligibility and Suppression. Events attach to the Contact the address resolves to, elseare kept by address.
     * @param bool|null $value Value to set for the track property.
    */
    public function setTrack(?bool $value): void {
        $this->getBackingStore()->set('track', $value);
    }

    /**
     * Sets the variables property value. Per-call variables merged into the template's subject and body (Liquid `{{ }}`)
     * @param JsonObject|null $value Value to set for the variables property.
    */
    public function setVariables(?JsonObject $value): void {
        $this->getBackingStore()->set('variables', $value);
    }

}
