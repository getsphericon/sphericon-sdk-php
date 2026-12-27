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
 * A WhatsApp message: a template Meta approved, by name and language, and the values it takes. Meta keeps the template's text, so it can change there.
*/
class WhatsAppContent implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsAppContent and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppContent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppContent {
        return new WhatsAppContent();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the body property value. The body's variables, in the template's order
     * @return array<WhatsAppVariable>|null
    */
    public function getBody(): ?array {
        $val = $this->getBackingStore()->get('body');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WhatsAppVariable::class);
            /** @var array<WhatsAppVariable>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'body'");
    }

    /**
     * Gets the buttons property value. The suffixes of the URL buttons that take one
     * @return array<WhatsAppButtonValue>|null
    */
    public function getButtons(): ?array {
        $val = $this->getBackingStore()->get('buttons');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WhatsAppButtonValue::class);
            /** @var array<WhatsAppButtonValue>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'buttons'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'body' => fn(ParseNode $n) => $o->setBody($n->getCollectionOfObjectValues([WhatsAppVariable::class, 'createFromDiscriminatorValue'])),
            'buttons' => fn(ParseNode $n) => $o->setButtons($n->getCollectionOfObjectValues([WhatsAppButtonValue::class, 'createFromDiscriminatorValue'])),
            'headerMedia' => fn(ParseNode $n) => $o->setHeaderMedia($n->getObjectValue([WhatsAppHeaderMedia::class, 'createFromDiscriminatorValue'])),
            'headerText' => fn(ParseNode $n) => $o->setHeaderText($n->getObjectValue([WhatsAppVariable::class, 'createFromDiscriminatorValue'])),
            'templateLanguage' => fn(ParseNode $n) => $o->setTemplateLanguage($n->getStringValue()),
            'templateName' => fn(ParseNode $n) => $o->setTemplateName($n->getStringValue()),
        ];
    }

    /**
     * Gets the headerMedia property value. The file of a media header, omitted when the template has none
     * @return WhatsAppHeaderMedia|null
    */
    public function getHeaderMedia(): ?WhatsAppHeaderMedia {
        $val = $this->getBackingStore()->get('headerMedia');
        if (is_null($val) || $val instanceof WhatsAppHeaderMedia) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'headerMedia'");
    }

    /**
     * Gets the headerText property value. The text header's variable, omitted when the header has none
     * @return WhatsAppVariable|null
    */
    public function getHeaderText(): ?WhatsAppVariable {
        $val = $this->getBackingStore()->get('headerText');
        if (is_null($val) || $val instanceof WhatsAppVariable) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'headerText'");
    }

    /**
     * Gets the templateLanguage property value. The template's language code, such as `en_US`
     * @return string|null
    */
    public function getTemplateLanguage(): ?string {
        $val = $this->getBackingStore()->get('templateLanguage');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'templateLanguage'");
    }

    /**
     * Gets the templateName property value. The template's name
     * @return string|null
    */
    public function getTemplateName(): ?string {
        $val = $this->getBackingStore()->get('templateName');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'templateName'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('body', $this->getBody());
        $writer->writeCollectionOfObjectValues('buttons', $this->getButtons());
        $writer->writeObjectValue('headerMedia', $this->getHeaderMedia());
        $writer->writeObjectValue('headerText', $this->getHeaderText());
        $writer->writeStringValue('templateLanguage', $this->getTemplateLanguage());
        $writer->writeStringValue('templateName', $this->getTemplateName());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the body property value. The body's variables, in the template's order
     * @param array<WhatsAppVariable>|null $value Value to set for the body property.
    */
    public function setBody(?array $value): void {
        $this->getBackingStore()->set('body', $value);
    }

    /**
     * Sets the buttons property value. The suffixes of the URL buttons that take one
     * @param array<WhatsAppButtonValue>|null $value Value to set for the buttons property.
    */
    public function setButtons(?array $value): void {
        $this->getBackingStore()->set('buttons', $value);
    }

    /**
     * Sets the headerMedia property value. The file of a media header, omitted when the template has none
     * @param WhatsAppHeaderMedia|null $value Value to set for the headerMedia property.
    */
    public function setHeaderMedia(?WhatsAppHeaderMedia $value): void {
        $this->getBackingStore()->set('headerMedia', $value);
    }

    /**
     * Sets the headerText property value. The text header's variable, omitted when the header has none
     * @param WhatsAppVariable|null $value Value to set for the headerText property.
    */
    public function setHeaderText(?WhatsAppVariable $value): void {
        $this->getBackingStore()->set('headerText', $value);
    }

    /**
     * Sets the templateLanguage property value. The template's language code, such as `en_US`
     * @param string|null $value Value to set for the templateLanguage property.
    */
    public function setTemplateLanguage(?string $value): void {
        $this->getBackingStore()->set('templateLanguage', $value);
    }

    /**
     * Sets the templateName property value. The template's name
     * @param string|null $value Value to set for the templateName property.
    */
    public function setTemplateName(?string $value): void {
        $this->getBackingStore()->set('templateName', $value);
    }

}
