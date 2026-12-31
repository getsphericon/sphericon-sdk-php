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
 * One table of a Warehouse feed. Each is loaded on its own, so one that fails does not stop the others.
*/
class WarehouseFeedTable implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WarehouseFeedTable and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WarehouseFeedTable
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WarehouseFeedTable {
        return new WarehouseFeedTable();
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
     * Gets the error property value. Why the last load failed; null once one succeeds. It is tried again after a pause that grows with the failures in a row, up to the interval of the feed.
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
            'lastLoadedAt' => fn(ParseNode $n) => $o->setLastLoadedAt($n->getObjectValue([Timestamp::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getEnumValue(WarehouseFeedTableName::class)),
            'nextLoadAt' => fn(ParseNode $n) => $o->setNextLoadAt($n->getObjectValue([Timestamp::class, 'createFromDiscriminatorValue'])),
            'startOverReason' => fn(ParseNode $n) => $o->setStartOverReason($n->getEnumValue(WarehouseFeedStartOverReason::class)),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(WarehouseFeedLoadState::class)),
            'stoppedAt' => fn(ParseNode $n) => $o->setStoppedAt($n->getObjectValue([Timestamp::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the lastLoadedAt property value. The table has everything written up to this time; null until the first load ends.
     * @return Timestamp|null
    */
    public function getLastLoadedAt(): ?Timestamp {
        $val = $this->getBackingStore()->get('lastLoadedAt');
        if (is_null($val) || $val instanceof Timestamp) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastLoadedAt'");
    }

    /**
     * Gets the name property value. A table of a Warehouse feed, by the name it has in the customer's database.
     * @return WarehouseFeedTableName|null
    */
    public function getName(): ?WarehouseFeedTableName {
        $val = $this->getBackingStore()->get('name');
        if (is_null($val) || $val instanceof WarehouseFeedTableName) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'name'");
    }

    /**
     * Gets the nextLoadAt property value. When the load of the interval goes on or the next one starts, or a failed one is tried again; null for a table that stopped. A load asked for does not move it.
     * @return Timestamp|null
    */
    public function getNextLoadAt(): ?Timestamp {
        $val = $this->getBackingStore()->get('nextLoadAt');
        if (is_null($val) || $val instanceof Timestamp) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'nextLoadAt'");
    }

    /**
     * Gets the startOverReason property value. Why everything is loaded again; null unless the state is `again`.
     * @return WarehouseFeedStartOverReason|null
    */
    public function getStartOverReason(): ?WarehouseFeedStartOverReason {
        $val = $this->getBackingStore()->get('startOverReason');
        if (is_null($val) || $val instanceof WarehouseFeedStartOverReason) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'startOverReason'");
    }

    /**
     * Gets the state property value. How far a table has come: `first` until the whole history is in it, then `following`. `again` while everything is loaded into a new table that then takes the place of this one: until then this one stays as it was, or is absent if it was dropped.
     * @return WarehouseFeedLoadState|null
    */
    public function getState(): ?WarehouseFeedLoadState {
        $val = $this->getBackingStore()->get('state');
        if (is_null($val) || $val instanceof WarehouseFeedLoadState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'state'");
    }

    /**
     * Gets the stoppedAt property value. When the loads stopped at a failure no other try mends, such as a refused password or a missing right; null while they go on. They go on once the Connection is authorized again.
     * @return Timestamp|null
    */
    public function getStoppedAt(): ?Timestamp {
        $val = $this->getBackingStore()->get('stoppedAt');
        if (is_null($val) || $val instanceof Timestamp) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'stoppedAt'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('error', $this->getError());
        $writer->writeObjectValue('lastLoadedAt', $this->getLastLoadedAt());
        $writer->writeEnumValue('name', $this->getName());
        $writer->writeObjectValue('nextLoadAt', $this->getNextLoadAt());
        $writer->writeEnumValue('startOverReason', $this->getStartOverReason());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeObjectValue('stoppedAt', $this->getStoppedAt());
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
     * Sets the error property value. Why the last load failed; null once one succeeds. It is tried again after a pause that grows with the failures in a row, up to the interval of the feed.
     * @param SyncRunErrorCode|null $value Value to set for the error property.
    */
    public function setError(?SyncRunErrorCode $value): void {
        $this->getBackingStore()->set('error', $value);
    }

    /**
     * Sets the lastLoadedAt property value. The table has everything written up to this time; null until the first load ends.
     * @param Timestamp|null $value Value to set for the lastLoadedAt property.
    */
    public function setLastLoadedAt(?Timestamp $value): void {
        $this->getBackingStore()->set('lastLoadedAt', $value);
    }

    /**
     * Sets the name property value. A table of a Warehouse feed, by the name it has in the customer's database.
     * @param WarehouseFeedTableName|null $value Value to set for the name property.
    */
    public function setName(?WarehouseFeedTableName $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the nextLoadAt property value. When the load of the interval goes on or the next one starts, or a failed one is tried again; null for a table that stopped. A load asked for does not move it.
     * @param Timestamp|null $value Value to set for the nextLoadAt property.
    */
    public function setNextLoadAt(?Timestamp $value): void {
        $this->getBackingStore()->set('nextLoadAt', $value);
    }

    /**
     * Sets the startOverReason property value. Why everything is loaded again; null unless the state is `again`.
     * @param WarehouseFeedStartOverReason|null $value Value to set for the startOverReason property.
    */
    public function setStartOverReason(?WarehouseFeedStartOverReason $value): void {
        $this->getBackingStore()->set('startOverReason', $value);
    }

    /**
     * Sets the state property value. How far a table has come: `first` until the whole history is in it, then `following`. `again` while everything is loaded into a new table that then takes the place of this one: until then this one stays as it was, or is absent if it was dropped.
     * @param WarehouseFeedLoadState|null $value Value to set for the state property.
    */
    public function setState(?WarehouseFeedLoadState $value): void {
        $this->getBackingStore()->set('state', $value);
    }

    /**
     * Sets the stoppedAt property value. When the loads stopped at a failure no other try mends, such as a refused password or a missing right; null while they go on. They go on once the Connection is authorized again.
     * @param Timestamp|null $value Value to set for the stoppedAt property.
    */
    public function setStoppedAt(?Timestamp $value): void {
        $this->getBackingStore()->set('stoppedAt', $value);
    }

}
