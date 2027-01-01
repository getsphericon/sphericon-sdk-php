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
 * The reading of a Connection's ad spend that is turned on.
*/
class AdSpendReadingSettings implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendReadingSettings and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendReadingSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendReadingSettings {
        return new AdSpendReadingSettings();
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
     * Gets the error property value. Why the last read failed; null once one succeeds.
     * @return SyncRunErrorCode|null
    */
    public function getError(): ?SyncRunErrorCode {
        $val = $this->getBackingStore()->get('error');
        if (is_null($val) || $val instanceof SyncRunErrorCode) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'error'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'error' => fn(ParseNode $n) => $o->setError($n->getEnumValue(SyncRunErrorCode::class)),
            'lastReadAt' => fn(ParseNode $n) => $o->setLastReadAt($n->getObjectValue([Timestamp::class, 'createFromDiscriminatorValue'])),
            'nextReadAt' => fn(ParseNode $n) => $o->setNextReadAt($n->getObjectValue([Timestamp::class, 'createFromDiscriminatorValue'])),
            'overlap' => fn(ParseNode $n) => $o->setOverlap($n->getCollectionOfObjectValues([AdSpendOverlap::class, 'createFromDiscriminatorValue'])),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(AdSpendReadingState::class)),
        ];
    }

    /**
     * Gets the lastReadAt property value. When a period was last read whole; null before the first.
     * @return Timestamp|null
    */
    public function getLastReadAt(): ?Timestamp {
        $val = $this->getBackingStore()->get('lastReadAt');
        if (is_null($val) || $val instanceof Timestamp) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastReadAt'");
    }

    /**
     * Gets the nextReadAt property value. When the next read or try is due; null while the reading waits or is paused.
     * @return Timestamp|null
    */
    public function getNextReadAt(): ?Timestamp {
        $val = $this->getBackingStore()->get('nextReadAt');
        if (is_null($val) || $val instanceof Timestamp) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'nextReadAt'");
    }

    /**
     * Gets the overlap property value. While the reading waits for a choice, the first places without one that it met.
     * @return array<AdSpendOverlap>|null
    */
    public function getOverlap(): ?array {
        $val = $this->getBackingStore()->get('overlap');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AdSpendOverlap::class);
            /** @var array<AdSpendOverlap>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'overlap'");
    }

    /**
     * Gets the state property value. Where it stands.
     * @return AdSpendReadingState|null
    */
    public function getState(): ?AdSpendReadingState {
        $val = $this->getBackingStore()->get('state');
        if (is_null($val) || $val instanceof AdSpendReadingState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'state'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('error', $this->getError());
        $writer->writeObjectValue('lastReadAt', $this->getLastReadAt());
        $writer->writeObjectValue('nextReadAt', $this->getNextReadAt());
        $writer->writeCollectionOfObjectValues('overlap', $this->getOverlap());
        $writer->writeEnumValue('state', $this->getState());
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
     * Sets the error property value. Why the last read failed; null once one succeeds.
     * @param SyncRunErrorCode|null $value Value to set for the error property.
    */
    public function setError(?SyncRunErrorCode $value): void {
        $this->getBackingStore()->set('error', $value);
    }

    /**
     * Sets the lastReadAt property value. When a period was last read whole; null before the first.
     * @param Timestamp|null $value Value to set for the lastReadAt property.
    */
    public function setLastReadAt(?Timestamp $value): void {
        $this->getBackingStore()->set('lastReadAt', $value);
    }

    /**
     * Sets the nextReadAt property value. When the next read or try is due; null while the reading waits or is paused.
     * @param Timestamp|null $value Value to set for the nextReadAt property.
    */
    public function setNextReadAt(?Timestamp $value): void {
        $this->getBackingStore()->set('nextReadAt', $value);
    }

    /**
     * Sets the overlap property value. While the reading waits for a choice, the first places without one that it met.
     * @param array<AdSpendOverlap>|null $value Value to set for the overlap property.
    */
    public function setOverlap(?array $value): void {
        $this->getBackingStore()->set('overlap', $value);
    }

    /**
     * Sets the state property value. Where it stands.
     * @param AdSpendReadingState|null $value Value to set for the state property.
    */
    public function setState(?AdSpendReadingState $value): void {
        $this->getBackingStore()->set('state', $value);
    }

}
