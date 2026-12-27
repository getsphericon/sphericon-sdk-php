<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * A variable of a template's text or button URL
*/
class WhatsAppTemplateVariable implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsAppTemplateVariable and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppTemplateVariable
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppTemplateVariable {
        return new WhatsAppTemplateVariable();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        $val = $this->getBackingStore()->get('additionalData');
        if (is_null($val) || is_array($val)) {
            /** @var array<string, mixed>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'additionalData'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'parameterName' => fn(ParseNode $n) => $o->setParameterName($n->getStringValue()),
            'placeholder' => fn(ParseNode $n) => $o->setPlaceholder($n->getStringValue()),
        ];
    }

    /**
     * Gets the parameterName property value. The name its value is sent under, empty for a numbered one
     * @return string|null
    */
    public function getParameterName(): ?string {
        $val = $this->getBackingStore()->get('parameterName');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'parameterName'");
    }

    /**
     * Gets the placeholder property value. What stands between the braces
     * @return string|null
    */
    public function getPlaceholder(): ?string {
        $val = $this->getBackingStore()->get('placeholder');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'placeholder'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('parameterName', $this->getParameterName());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->getBackingStore()->set('additionalData', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the parameterName property value. The name its value is sent under, empty for a numbered one
     * @param string|null $value Value to set for the parameterName property.
    */
    public function setParameterName(?string $value): void {
        $this->getBackingStore()->set('parameterName', $value);
    }

    /**
     * Sets the placeholder property value. What stands between the braces
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->getBackingStore()->set('placeholder', $value);
    }

}
