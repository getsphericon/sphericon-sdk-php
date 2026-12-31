<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * The Variant of a WhatsApp Broadcast as an update writes it
*/
class UpdateWhatsAppBroadcastVariantInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new UpdateWhatsAppBroadcastVariantInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateWhatsAppBroadcastVariantInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateWhatsAppBroadcastVariantInput {
        return new UpdateWhatsAppBroadcastVariantInput();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the channel property value. The Channel the content is for: the Broadcast's own
     * @return UpdateWhatsAppBroadcastVariantInput_channel|null
    */
    public function getChannel(): ?UpdateWhatsAppBroadcastVariantInput_channel {
        $val = $this->getBackingStore()->get('channel');
        if (is_null($val) || $val instanceof UpdateWhatsAppBroadcastVariantInput_channel) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channel'");
    }

    /**
     * Gets the content property value. The template and the values it takes, written whole
     * @return WhatsAppContent|null
    */
    public function getContent(): ?WhatsAppContent {
        $val = $this->getBackingStore()->get('content');
        if (is_null($val) || $val instanceof WhatsAppContent) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'content'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(UpdateWhatsAppBroadcastVariantInput_channel::class)),
            'content' => fn(ParseNode $n) => $o->setContent($n->getObjectValue([WhatsAppContent::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id of the Variant to write; omitted is the Variant at its place in the list when no Variant names an id, else a new one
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeObjectValue('content', $this->getContent());
        $writer->writeStringValue('id', $this->getId());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the channel property value. The Channel the content is for: the Broadcast's own
     * @param UpdateWhatsAppBroadcastVariantInput_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?UpdateWhatsAppBroadcastVariantInput_channel $value): void {
        $this->getBackingStore()->set('channel', $value);
    }

    /**
     * Sets the content property value. The template and the values it takes, written whole
     * @param WhatsAppContent|null $value Value to set for the content property.
    */
    public function setContent(?WhatsAppContent $value): void {
        $this->getBackingStore()->set('content', $value);
    }

    /**
     * Sets the id property value. The id of the Variant to write; omitted is the Variant at its place in the list when no Variant names an id, else a new one
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

}
