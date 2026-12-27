<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * A Step that sends a WhatsApp message, as a request writes it
*/
class WhatsAppStepInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsAppStepInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppStepInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppStepInput {
        return new WhatsAppStepInput();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the content property value. The template and its values, as on a stored WhatsApp Step; null or omitted while none is chosen. Publish refuses a template Meta does not offer as written: not chosen, gone, unapproved, not marketing, or with a variable unmapped or a button URL since changed.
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
            'content' => fn(ParseNode $n) => $o->setContent($n->getObjectValue([WhatsAppContent::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'integrationId' => fn(ParseNode $n) => $o->setIntegrationId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(WhatsAppStepInput_type::class)),
        ];
    }

    /**
     * Gets the id property value. The Step's id; omitted, the Step is given one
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
     * Gets the integrationId property value. The Integration the Step sends through, of the WhatsApp Channel; null or omitted is the Channel's default
     * @return EntityId|null
    */
    public function getIntegrationId(): ?EntityId {
        $val = $this->getBackingStore()->get('integrationId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'integrationId'");
    }

    /**
     * Gets the type property value. The type property
     * @return WhatsAppStepInput_type|null
    */
    public function getType(): ?WhatsAppStepInput_type {
        $val = $this->getBackingStore()->get('type');
        if (is_null($val) || $val instanceof WhatsAppStepInput_type) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'type'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('content', $this->getContent());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('integrationId', $this->getIntegrationId());
        $writer->writeEnumValue('type', $this->getType());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the content property value. The template and its values, as on a stored WhatsApp Step; null or omitted while none is chosen. Publish refuses a template Meta does not offer as written: not chosen, gone, unapproved, not marketing, or with a variable unmapped or a button URL since changed.
     * @param WhatsAppContent|null $value Value to set for the content property.
    */
    public function setContent(?WhatsAppContent $value): void {
        $this->getBackingStore()->set('content', $value);
    }

    /**
     * Sets the id property value. The Step's id; omitted, the Step is given one
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

    /**
     * Sets the integrationId property value. The Integration the Step sends through, of the WhatsApp Channel; null or omitted is the Channel's default
     * @param EntityId|null $value Value to set for the integrationId property.
    */
    public function setIntegrationId(?EntityId $value): void {
        $this->getBackingStore()->set('integrationId', $value);
    }

    /**
     * Sets the type property value. The type property
     * @param WhatsAppStepInput_type|null $value Value to set for the type property.
    */
    public function setType(?WhatsAppStepInput_type $value): void {
        $this->getBackingStore()->set('type', $value);
    }

}
