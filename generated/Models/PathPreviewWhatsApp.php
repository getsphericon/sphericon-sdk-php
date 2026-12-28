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
 * The WhatsApp template message a send Step would send: the values rendered for the Contact. Meta keeps the template's text, which the Integration's template list reads.
*/
class PathPreviewWhatsApp implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new PathPreviewWhatsApp and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PathPreviewWhatsApp
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PathPreviewWhatsApp {
        return new PathPreviewWhatsApp();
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
     * Gets the body property value. The values of the body's variables, in the content's order
     * @return array<string>|null
    */
    public function getBody(): ?array {
        $val = $this->getBackingStore()->get('body');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'body'");
    }

    /**
     * Gets the buttons property value. The suffixes of the URL buttons that take one, in the content's order. A full link of a button whose `tracksSuffix` is set is the page the button opens: a send puts a short link in its place
     * @return array<string>|null
    */
    public function getButtons(): ?array {
        $val = $this->getBackingStore()->get('buttons');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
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
            'body' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setBody($val);
            },
            'buttons' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setButtons($val);
            },
            'headerMediaUrl' => fn(ParseNode $n) => $o->setHeaderMediaUrl($n->getStringValue()),
            'headerText' => fn(ParseNode $n) => $o->setHeaderText($n->getStringValue()),
            'integrationId' => fn(ParseNode $n) => $o->setIntegrationId($n->getStringValue()),
            'templateLanguage' => fn(ParseNode $n) => $o->setTemplateLanguage($n->getStringValue()),
            'templateName' => fn(ParseNode $n) => $o->setTemplateName($n->getStringValue()),
        ];
    }

    /**
     * Gets the headerMediaUrl property value. The media header's URL, empty when there is none
     * @return string|null
    */
    public function getHeaderMediaUrl(): ?string {
        $val = $this->getBackingStore()->get('headerMediaUrl');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'headerMediaUrl'");
    }

    /**
     * Gets the headerText property value. The value of the text header's variable, empty when there is none
     * @return string|null
    */
    public function getHeaderText(): ?string {
        $val = $this->getBackingStore()->get('headerText');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'headerText'");
    }

    /**
     * Gets the integrationId property value. The Integration the message would go through, omitted when the Workspace is held or has none for WhatsApp
     * @return string|null
    */
    public function getIntegrationId(): ?string {
        $val = $this->getBackingStore()->get('integrationId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'integrationId'");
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
        $writer->writeCollectionOfPrimitiveValues('body', $this->getBody());
        $writer->writeCollectionOfPrimitiveValues('buttons', $this->getButtons());
        $writer->writeStringValue('headerMediaUrl', $this->getHeaderMediaUrl());
        $writer->writeStringValue('headerText', $this->getHeaderText());
        $writer->writeStringValue('integrationId', $this->getIntegrationId());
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
     * Sets the body property value. The values of the body's variables, in the content's order
     * @param array<string>|null $value Value to set for the body property.
    */
    public function setBody(?array $value): void {
        $this->getBackingStore()->set('body', $value);
    }

    /**
     * Sets the buttons property value. The suffixes of the URL buttons that take one, in the content's order. A full link of a button whose `tracksSuffix` is set is the page the button opens: a send puts a short link in its place
     * @param array<string>|null $value Value to set for the buttons property.
    */
    public function setButtons(?array $value): void {
        $this->getBackingStore()->set('buttons', $value);
    }

    /**
     * Sets the headerMediaUrl property value. The media header's URL, empty when there is none
     * @param string|null $value Value to set for the headerMediaUrl property.
    */
    public function setHeaderMediaUrl(?string $value): void {
        $this->getBackingStore()->set('headerMediaUrl', $value);
    }

    /**
     * Sets the headerText property value. The value of the text header's variable, empty when there is none
     * @param string|null $value Value to set for the headerText property.
    */
    public function setHeaderText(?string $value): void {
        $this->getBackingStore()->set('headerText', $value);
    }

    /**
     * Sets the integrationId property value. The Integration the message would go through, omitted when the Workspace is held or has none for WhatsApp
     * @param string|null $value Value to set for the integrationId property.
    */
    public function setIntegrationId(?string $value): void {
        $this->getBackingStore()->set('integrationId', $value);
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
