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
 * The suffix of one URL button, as stored
*/
class StoredWhatsAppButtonValue implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new StoredWhatsAppButtonValue and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StoredWhatsAppButtonValue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StoredWhatsAppButtonValue {
        return new StoredWhatsAppButtonValue();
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
            'index' => fn(ParseNode $n) => $o->setIndex($n->getIntegerValue()),
            'parameterName' => fn(ParseNode $n) => $o->setParameterName($n->getStringValue()),
            'suffix' => fn(ParseNode $n) => $o->setSuffix($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the index property value. The button's place among the template's buttons, from 0
     * @return int|null
    */
    public function getIndex(): ?int {
        $val = $this->getBackingStore()->get('index');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'index'");
    }

    /**
     * Gets the parameterName property value. The name of the URL's variable, empty for a numbered one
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
     * Gets the suffix property value. A Liquid expression appended to the button's URL. A full link here is tracked, and goes out as a short link, when the button's `tracksSuffix` is set
     * @return string|null
    */
    public function getSuffix(): ?string {
        $val = $this->getBackingStore()->get('suffix');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'suffix'");
    }

    /**
     * Gets the url property value. The button's URL as the template list gives it, with its variable
     * @return string|null
    */
    public function getUrl(): ?string {
        $val = $this->getBackingStore()->get('url');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'url'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('index', $this->getIndex());
        $writer->writeStringValue('parameterName', $this->getParameterName());
        $writer->writeStringValue('suffix', $this->getSuffix());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the index property value. The button's place among the template's buttons, from 0
     * @param int|null $value Value to set for the index property.
    */
    public function setIndex(?int $value): void {
        $this->getBackingStore()->set('index', $value);
    }

    /**
     * Sets the parameterName property value. The name of the URL's variable, empty for a numbered one
     * @param string|null $value Value to set for the parameterName property.
    */
    public function setParameterName(?string $value): void {
        $this->getBackingStore()->set('parameterName', $value);
    }

    /**
     * Sets the suffix property value. A Liquid expression appended to the button's URL. A full link here is tracked, and goes out as a short link, when the button's `tracksSuffix` is set
     * @param string|null $value Value to set for the suffix property.
    */
    public function setSuffix(?string $value): void {
        $this->getBackingStore()->set('suffix', $value);
    }

    /**
     * Sets the url property value. The button's URL as the template list gives it, with its variable
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->getBackingStore()->set('url', $value);
    }

}
