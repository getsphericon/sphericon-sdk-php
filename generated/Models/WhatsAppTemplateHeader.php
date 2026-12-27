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
 * A template's header: a text, or a file of `mediaKind`
*/
class WhatsAppTemplateHeader implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsAppTemplateHeader and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppTemplateHeader
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppTemplateHeader {
        return new WhatsAppTemplateHeader();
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
            'mediaKind' => fn(ParseNode $n) => $o->setMediaKind($n->getEnumValue(WhatsAppMediaKind::class)),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'variables' => fn(ParseNode $n) => $o->setVariables($n->getCollectionOfObjectValues([WhatsAppTemplateVariable::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the mediaKind property value. The kind of file a media header takes, null for a text header
     * @return WhatsAppMediaKind|null
    */
    public function getMediaKind(): ?WhatsAppMediaKind {
        $val = $this->getBackingStore()->get('mediaKind');
        if (is_null($val) || $val instanceof WhatsAppMediaKind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'mediaKind'");
    }

    /**
     * Gets the text property value. The header's text, empty for a media header
     * @return string|null
    */
    public function getText(): ?string {
        $val = $this->getBackingStore()->get('text');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'text'");
    }

    /**
     * Gets the variables property value. The text's variable
     * @return array<WhatsAppTemplateVariable>|null
    */
    public function getVariables(): ?array {
        $val = $this->getBackingStore()->get('variables');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WhatsAppTemplateVariable::class);
            /** @var array<WhatsAppTemplateVariable>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'variables'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('mediaKind', $this->getMediaKind());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeCollectionOfObjectValues('variables', $this->getVariables());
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
     * Sets the mediaKind property value. The kind of file a media header takes, null for a text header
     * @param WhatsAppMediaKind|null $value Value to set for the mediaKind property.
    */
    public function setMediaKind(?WhatsAppMediaKind $value): void {
        $this->getBackingStore()->set('mediaKind', $value);
    }

    /**
     * Sets the text property value. The header's text, empty for a media header
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->getBackingStore()->set('text', $value);
    }

    /**
     * Sets the variables property value. The text's variable
     * @param array<WhatsAppTemplateVariable>|null $value Value to set for the variables property.
    */
    public function setVariables(?array $value): void {
        $this->getBackingStore()->set('variables', $value);
    }

}
