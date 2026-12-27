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
 * The value of one variable, as stored
*/
class StoredWhatsAppVariable implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new StoredWhatsAppVariable and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StoredWhatsAppVariable
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StoredWhatsAppVariable {
        return new StoredWhatsAppVariable();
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
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the parameterName property value. The name the value is sent under, as the template list gives it: empty for a numbered variable, whose value goes by its place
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
     * Gets the placeholder property value. What stands between the braces in the template's text, such as `1` or `first_name`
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
     * Gets the value property value. A Liquid expression the value is rendered from
     * @return string|null
    */
    public function getValue(): ?string {
        $val = $this->getBackingStore()->get('value');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'value'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('parameterName', $this->getParameterName());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the parameterName property value. The name the value is sent under, as the template list gives it: empty for a numbered variable, whose value goes by its place
     * @param string|null $value Value to set for the parameterName property.
    */
    public function setParameterName(?string $value): void {
        $this->getBackingStore()->set('parameterName', $value);
    }

    /**
     * Sets the placeholder property value. What stands between the braces in the template's text, such as `1` or `first_name`
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->getBackingStore()->set('placeholder', $value);
    }

    /**
     * Sets the value property value. A Liquid expression the value is rendered from
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->getBackingStore()->set('value', $value);
    }

}
