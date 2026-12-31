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
 * A Warehouse feed that is turned on (ADR 0417).
*/
class WarehouseFeedSettings implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WarehouseFeedSettings and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WarehouseFeedSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WarehouseFeedSettings {
        return new WarehouseFeedSettings();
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
            'interval' => fn(ParseNode $n) => $o->setInterval($n->getEnumValue(WarehouseFeedInterval::class)),
            'loading' => fn(ParseNode $n) => $o->setLoading($n->getBooleanValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(WarehouseFeedState::class)),
            'tables' => fn(ParseNode $n) => $o->setTables($n->getCollectionOfObjectValues([WarehouseFeedTable::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the interval property value. How often a Warehouse feed loads its tables.
     * @return WarehouseFeedInterval|null
    */
    public function getInterval(): ?WarehouseFeedInterval {
        $val = $this->getBackingStore()->get('interval');
        if (is_null($val) || $val instanceof WarehouseFeedInterval) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'interval'");
    }

    /**
     * Gets the loading property value. Whether a load is under way, about to start or put off for a while.
     * @return bool|null
    */
    public function getLoading(): ?bool {
        $val = $this->getBackingStore()->get('loading');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'loading'");
    }

    /**
     * Gets the state property value. Whether a Warehouse feed loads: `paused` when a Member paused it, and while its Connection is paused.
     * @return WarehouseFeedState|null
    */
    public function getState(): ?WarehouseFeedState {
        $val = $this->getBackingStore()->get('state');
        if (is_null($val) || $val instanceof WarehouseFeedState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'state'");
    }

    /**
     * Gets the tables property value. The tables property
     * @return array<WarehouseFeedTable>|null
    */
    public function getTables(): ?array {
        $val = $this->getBackingStore()->get('tables');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WarehouseFeedTable::class);
            /** @var array<WarehouseFeedTable>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'tables'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('interval', $this->getInterval());
        $writer->writeBooleanValue('loading', $this->getLoading());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeCollectionOfObjectValues('tables', $this->getTables());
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
     * Sets the interval property value. How often a Warehouse feed loads its tables.
     * @param WarehouseFeedInterval|null $value Value to set for the interval property.
    */
    public function setInterval(?WarehouseFeedInterval $value): void {
        $this->getBackingStore()->set('interval', $value);
    }

    /**
     * Sets the loading property value. Whether a load is under way, about to start or put off for a while.
     * @param bool|null $value Value to set for the loading property.
    */
    public function setLoading(?bool $value): void {
        $this->getBackingStore()->set('loading', $value);
    }

    /**
     * Sets the state property value. Whether a Warehouse feed loads: `paused` when a Member paused it, and while its Connection is paused.
     * @param WarehouseFeedState|null $value Value to set for the state property.
    */
    public function setState(?WarehouseFeedState $value): void {
        $this->getBackingStore()->set('state', $value);
    }

    /**
     * Sets the tables property value. The tables property
     * @param array<WarehouseFeedTable>|null $value Value to set for the tables property.
    */
    public function setTables(?array $value): void {
        $this->getBackingStore()->set('tables', $value);
    }

}
