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
 * The Variant of an email Broadcast as an update writes it: an omitted field keeps its value
*/
class UpdateEmailBroadcastVariantInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new UpdateEmailBroadcastVariantInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateEmailBroadcastVariantInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateEmailBroadcastVariantInput {
        return new UpdateEmailBroadcastVariantInput();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the channel property value. The Channel the content is for: the Broadcast's own, which an update cannot change
     * @return UpdateEmailBroadcastVariantInput_channel|null
    */
    public function getChannel(): ?UpdateEmailBroadcastVariantInput_channel {
        $val = $this->getBackingStore()->get('channel');
        if (is_null($val) || $val instanceof UpdateEmailBroadcastVariantInput_channel) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channel'");
    }

    /**
     * Gets the doc property value. The message's document of Email blocks (ADR 0218). The server checks it and the style and renders the body from them, the subject and the preview text in the same save; an invalid document or style is a 400 with every reason and nothing is stored. Omitted on update keeps the stored one.
     * @return array<EmailBlock>|null
    */
    public function getDoc(): ?array {
        $val = $this->getBackingStore()->get('doc');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, EmailBlock::class);
            /** @var array<EmailBlock>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'doc'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(UpdateEmailBroadcastVariantInput_channel::class)),
            'doc' => fn(ParseNode $n) => $o->setDoc($n->getCollectionOfObjectValues([EmailBlock::class, 'createFromDiscriminatorValue'])),
            'fromName' => fn(ParseNode $n) => $o->setFromName($n->getObjectValue([UpdateEmailBroadcastVariantInput_fromName::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'previewText' => fn(ParseNode $n) => $o->setPreviewText($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getObjectValue([MessageStyleInput::class, 'createFromDiscriminatorValue'])),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
        ];
    }

    /**
     * Gets the fromName property value. Sender display name; null or omitted on create means the integration's default, null on update goes back to it
     * @return UpdateEmailBroadcastVariantInput_fromName|null
    */
    public function getFromName(): ?UpdateEmailBroadcastVariantInput_fromName {
        $val = $this->getBackingStore()->get('fromName');
        if (is_null($val) || $val instanceof UpdateEmailBroadcastVariantInput_fromName) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'fromName'");
    }

    /**
     * Gets the id property value. The id of the Variant to write; omitted is the Variant at its place in the list when no Variant names an id, else a new one. An id the Broadcast has no Variant of is refused with 400.
     * @return string|null
    */
    public function getId(): ?string {
        $val = $this->getBackingStore()->get('id');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'id'");
    }

    /**
     * Gets the previewText property value. The line an inbox shows after the subject; empty for none. Omitted on create is none, on update keeps the stored one.
     * @return string|null
    */
    public function getPreviewText(): ?string {
        $val = $this->getBackingStore()->get('previewText');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'previewText'");
    }

    /**
     * Gets the style property value. The message's style; omitted on create takes the Workspace's Brand kit, on update keeps the stored one
     * @return MessageStyleInput|null
    */
    public function getStyle(): ?MessageStyleInput {
        $val = $this->getBackingStore()->get('style');
        if (is_null($val) || $val instanceof MessageStyleInput) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'style'");
    }

    /**
     * Gets the subject property value. Email subject line
     * @return string|null
    */
    public function getSubject(): ?string {
        $val = $this->getBackingStore()->get('subject');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'subject'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeCollectionOfObjectValues('doc', $this->getDoc());
        $writer->writeObjectValue('fromName', $this->getFromName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('previewText', $this->getPreviewText());
        $writer->writeObjectValue('style', $this->getStyle());
        $writer->writeStringValue('subject', $this->getSubject());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the channel property value. The Channel the content is for: the Broadcast's own, which an update cannot change
     * @param UpdateEmailBroadcastVariantInput_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?UpdateEmailBroadcastVariantInput_channel $value): void {
        $this->getBackingStore()->set('channel', $value);
    }

    /**
     * Sets the doc property value. The message's document of Email blocks (ADR 0218). The server checks it and the style and renders the body from them, the subject and the preview text in the same save; an invalid document or style is a 400 with every reason and nothing is stored. Omitted on update keeps the stored one.
     * @param array<EmailBlock>|null $value Value to set for the doc property.
    */
    public function setDoc(?array $value): void {
        $this->getBackingStore()->set('doc', $value);
    }

    /**
     * Sets the fromName property value. Sender display name; null or omitted on create means the integration's default, null on update goes back to it
     * @param UpdateEmailBroadcastVariantInput_fromName|null $value Value to set for the fromName property.
    */
    public function setFromName(?UpdateEmailBroadcastVariantInput_fromName $value): void {
        $this->getBackingStore()->set('fromName', $value);
    }

    /**
     * Sets the id property value. The id of the Variant to write; omitted is the Variant at its place in the list when no Variant names an id, else a new one. An id the Broadcast has no Variant of is refused with 400.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

    /**
     * Sets the previewText property value. The line an inbox shows after the subject; empty for none. Omitted on create is none, on update keeps the stored one.
     * @param string|null $value Value to set for the previewText property.
    */
    public function setPreviewText(?string $value): void {
        $this->getBackingStore()->set('previewText', $value);
    }

    /**
     * Sets the style property value. The message's style; omitted on create takes the Workspace's Brand kit, on update keeps the stored one
     * @param MessageStyleInput|null $value Value to set for the style property.
    */
    public function setStyle(?MessageStyleInput $value): void {
        $this->getBackingStore()->set('style', $value);
    }

    /**
     * Sets the subject property value. Email subject line
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->getBackingStore()->set('subject', $value);
    }

}
