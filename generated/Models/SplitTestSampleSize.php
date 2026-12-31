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
 * A Split test's group size against the size needed
*/
class SplitTestSampleSize implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SplitTestSampleSize and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SplitTestSampleSize
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SplitTestSampleSize {
        return new SplitTestSampleSize();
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
            'lift' => fn(ParseNode $n) => $o->setLift($n->getFloatValue()),
            'needed' => fn(ParseNode $n) => $o->setNeeded($n->getIntegerValue()),
            'perVariant' => fn(ParseNode $n) => $o->setPerVariant($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the lift property value. The relative lift `needed` is for (0–1)
     * @return float|null
    */
    public function getLift(): ?float {
        $val = $this->getBackingStore()->get('lift');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lift'");
    }

    /**
     * Gets the needed property value. Messages per Variant needed to see `lift` on the recent click rate (two-sided alpha 0.05, power 0.8); absent without recent clicks
     * @return int|null
    */
    public function getNeeded(): ?int {
        $val = $this->getBackingStore()->get('needed');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'needed'");
    }

    /**
     * Gets the perVariant property value. Test recipients per Variant
     * @return int|null
    */
    public function getPerVariant(): ?int {
        $val = $this->getBackingStore()->get('perVariant');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'perVariant'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('lift', $this->getLift());
        $writer->writeIntegerValue('needed', $this->getNeeded());
        $writer->writeIntegerValue('perVariant', $this->getPerVariant());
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
     * Sets the lift property value. The relative lift `needed` is for (0–1)
     * @param float|null $value Value to set for the lift property.
    */
    public function setLift(?float $value): void {
        $this->getBackingStore()->set('lift', $value);
    }

    /**
     * Sets the needed property value. Messages per Variant needed to see `lift` on the recent click rate (two-sided alpha 0.05, power 0.8); absent without recent clicks
     * @param int|null $value Value to set for the needed property.
    */
    public function setNeeded(?int $value): void {
        $this->getBackingStore()->set('needed', $value);
    }

    /**
     * Sets the perVariant property value. Test recipients per Variant
     * @param int|null $value Value to set for the perVariant property.
    */
    public function setPerVariant(?int $value): void {
        $this->getBackingStore()->set('perVariant', $value);
    }

}
