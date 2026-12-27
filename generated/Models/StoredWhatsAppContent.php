<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * A WhatsApp message as a Broadcast keeps it: its template and the values it takes
*/
class StoredWhatsAppContent implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new StoredWhatsAppContent and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StoredWhatsAppContent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StoredWhatsAppContent {
        return new StoredWhatsAppContent();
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
     * Gets the body property value. The body's variables, in the template's order
     * @return array<StoredWhatsAppVariable>|null
    */
    public function getBody(): ?array {
        $val = $this->getBackingStore()->get('body');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, StoredWhatsAppVariable::class);
            /** @var array<StoredWhatsAppVariable>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'body'");
    }

    /**
     * Gets the buttons property value. The suffixes of the URL buttons that take one
     * @return array<StoredWhatsAppButtonValue>|null
    */
    public function getButtons(): ?array {
        $val = $this->getBackingStore()->get('buttons');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, StoredWhatsAppButtonValue::class);
            /** @var array<StoredWhatsAppButtonValue>|null $val */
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
            'body' => fn(ParseNode $n) => $o->setBody($n->getCollectionOfObjectValues([StoredWhatsAppVariable::class, 'createFromDiscriminatorValue'])),
            'buttons' => fn(ParseNode $n) => $o->setButtons($n->getCollectionOfObjectValues([StoredWhatsAppButtonValue::class, 'createFromDiscriminatorValue'])),
            'headerMedia' => fn(ParseNode $n) => $o->setHeaderMedia($n->getObjectValue([StoredWhatsAppHeaderMedia::class, 'createFromDiscriminatorValue'])),
            'headerText' => fn(ParseNode $n) => $o->setHeaderText($n->getObjectValue([StoredWhatsAppVariable::class, 'createFromDiscriminatorValue'])),
            'templateLanguage' => fn(ParseNode $n) => $o->setTemplateLanguage($n->getStringValue()),
            'templateName' => fn(ParseNode $n) => $o->setTemplateName($n->getStringValue()),
        ];
    }

    /**
     * Gets the headerMedia property value. The file of a media header, omitted when the template has none
     * @return StoredWhatsAppHeaderMedia|null
    */
    public function getHeaderMedia(): ?StoredWhatsAppHeaderMedia {
        $val = $this->getBackingStore()->get('headerMedia');
        if (is_null($val) || $val instanceof StoredWhatsAppHeaderMedia) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'headerMedia'");
    }

    /**
     * Gets the headerText property value. The text header's variable, omitted when the header has none
     * @return StoredWhatsAppVariable|null
    */
    public function getHeaderText(): ?StoredWhatsAppVariable {
        $val = $this->getBackingStore()->get('headerText');
        if (is_null($val) || $val instanceof StoredWhatsAppVariable) {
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
     * Sets the body property value. The body's variables, in the template's order
     * @param array<StoredWhatsAppVariable>|null $value Value to set for the body property.
    */
    public function setBody(?array $value): void {
        $this->getBackingStore()->set('body', $value);
    }

    /**
     * Sets the buttons property value. The suffixes of the URL buttons that take one
     * @param array<StoredWhatsAppButtonValue>|null $value Value to set for the buttons property.
    */
    public function setButtons(?array $value): void {
        $this->getBackingStore()->set('buttons', $value);
    }

    /**
     * Sets the headerMedia property value. The file of a media header, omitted when the template has none
     * @param StoredWhatsAppHeaderMedia|null $value Value to set for the headerMedia property.
    */
    public function setHeaderMedia(?StoredWhatsAppHeaderMedia $value): void {
        $this->getBackingStore()->set('headerMedia', $value);
    }

    /**
     * Sets the headerText property value. The text header's variable, omitted when the header has none
     * @param StoredWhatsAppVariable|null $value Value to set for the headerText property.
    */
    public function setHeaderText(?StoredWhatsAppVariable $value): void {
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
