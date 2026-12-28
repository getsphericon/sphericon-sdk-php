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
 * How the callbacks a Provider sends only to the account's address reach the app (ADR 0309).
*/
class AccountCallback implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AccountCallback and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccountCallback
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccountCallback {
        return new AccountCallback();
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
            'setup' => fn(ParseNode $n) => $o->setSetup($n->getEnumValue(CallbackSetup::class)),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
            'verifyToken' => fn(ParseNode $n) => $o->setVerifyToken($n->getStringValue()),
        ];
    }

    /**
     * Gets the setup property value. How the callbacks of an SMS or a WhatsApp sender reach the Integration's hook (ADR 0308).
     * @return CallbackSetup|null
    */
    public function getSetup(): ?CallbackSetup {
        $val = $this->getBackingStore()->get('setup');
        if (is_null($val) || $val instanceof CallbackSetup) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'setup'");
    }

    /**
     * Gets the url property value. The address to paste into the Provider; present only while `setup` is `manual`.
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
     * Gets the verifyToken property value. The verify token to paste beside it; present only while `setup` is `manual`.
     * @return string|null
    */
    public function getVerifyToken(): ?string {
        $val = $this->getBackingStore()->get('verifyToken');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'verifyToken'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('setup', $this->getSetup());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeStringValue('verifyToken', $this->getVerifyToken());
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
     * Sets the setup property value. How the callbacks of an SMS or a WhatsApp sender reach the Integration's hook (ADR 0308).
     * @param CallbackSetup|null $value Value to set for the setup property.
    */
    public function setSetup(?CallbackSetup $value): void {
        $this->getBackingStore()->set('setup', $value);
    }

    /**
     * Sets the url property value. The address to paste into the Provider; present only while `setup` is `manual`.
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->getBackingStore()->set('url', $value);
    }

    /**
     * Sets the verifyToken property value. The verify token to paste beside it; present only while `setup` is `manual`.
     * @param string|null $value Value to set for the verifyToken property.
    */
    public function setVerifyToken(?string $value): void {
        $this->getBackingStore()->set('verifyToken', $value);
    }

}
