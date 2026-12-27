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
 * An approved marketing template of a number's Messaging account
*/
class WhatsAppTemplate implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsAppTemplate and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppTemplate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppTemplate {
        return new WhatsAppTemplate();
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
     * Gets the body property value. The body
     * @return WhatsAppTemplateBody|null
    */
    public function getBody(): ?WhatsAppTemplateBody {
        $val = $this->getBackingStore()->get('body');
        if (is_null($val) || $val instanceof WhatsAppTemplateBody) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'body'");
    }

    /**
     * Gets the buttons property value. The buttons, in their order
     * @return array<WhatsAppTemplateButton>|null
    */
    public function getButtons(): ?array {
        $val = $this->getBackingStore()->get('buttons');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WhatsAppTemplateButton::class);
            /** @var array<WhatsAppTemplateButton>|null $val */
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
            'body' => fn(ParseNode $n) => $o->setBody($n->getObjectValue([WhatsAppTemplateBody::class, 'createFromDiscriminatorValue'])),
            'buttons' => fn(ParseNode $n) => $o->setButtons($n->getCollectionOfObjectValues([WhatsAppTemplateButton::class, 'createFromDiscriminatorValue'])),
            'footer' => fn(ParseNode $n) => $o->setFooter($n->getStringValue()),
            'header' => fn(ParseNode $n) => $o->setHeader($n->getObjectValue([WhatsAppTemplateHeader::class, 'createFromDiscriminatorValue'])),
            'language' => fn(ParseNode $n) => $o->setLanguage($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
        ];
    }

    /**
     * Gets the footer property value. The footer's text, empty when it has none
     * @return string|null
    */
    public function getFooter(): ?string {
        $val = $this->getBackingStore()->get('footer');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'footer'");
    }

    /**
     * Gets the header property value. The header, null when it has none
     * @return WhatsAppTemplateHeader|null
    */
    public function getHeader(): ?WhatsAppTemplateHeader {
        $val = $this->getBackingStore()->get('header');
        if (is_null($val) || $val instanceof WhatsAppTemplateHeader) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'header'");
    }

    /**
     * Gets the language property value. Its language code
     * @return string|null
    */
    public function getLanguage(): ?string {
        $val = $this->getBackingStore()->get('language');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'language'");
    }

    /**
     * Gets the name property value. The template's name
     * @return string|null
    */
    public function getName(): ?string {
        $val = $this->getBackingStore()->get('name');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'name'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('body', $this->getBody());
        $writer->writeCollectionOfObjectValues('buttons', $this->getButtons());
        $writer->writeStringValue('footer', $this->getFooter());
        $writer->writeObjectValue('header', $this->getHeader());
        $writer->writeStringValue('language', $this->getLanguage());
        $writer->writeStringValue('name', $this->getName());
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
     * Sets the body property value. The body
     * @param WhatsAppTemplateBody|null $value Value to set for the body property.
    */
    public function setBody(?WhatsAppTemplateBody $value): void {
        $this->getBackingStore()->set('body', $value);
    }

    /**
     * Sets the buttons property value. The buttons, in their order
     * @param array<WhatsAppTemplateButton>|null $value Value to set for the buttons property.
    */
    public function setButtons(?array $value): void {
        $this->getBackingStore()->set('buttons', $value);
    }

    /**
     * Sets the footer property value. The footer's text, empty when it has none
     * @param string|null $value Value to set for the footer property.
    */
    public function setFooter(?string $value): void {
        $this->getBackingStore()->set('footer', $value);
    }

    /**
     * Sets the header property value. The header, null when it has none
     * @param WhatsAppTemplateHeader|null $value Value to set for the header property.
    */
    public function setHeader(?WhatsAppTemplateHeader $value): void {
        $this->getBackingStore()->set('header', $value);
    }

    /**
     * Sets the language property value. Its language code
     * @param string|null $value Value to set for the language property.
    */
    public function setLanguage(?string $value): void {
        $this->getBackingStore()->set('language', $value);
    }

    /**
     * Sets the name property value. The template's name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

}
