<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Request body for settling an overlap of ad spend.
*/
class SettleAdSpendOverlapInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SettleAdSpendOverlapInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SettleAdSpendOverlapInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SettleAdSpendOverlapInput {
        return new SettleAdSpendOverlapInput();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the choice property value. What becomes of the given spend.
     * @return AdSpendOverlapChoice|null
    */
    public function getChoice(): ?AdSpendOverlapChoice {
        $val = $this->getBackingStore()->get('choice');
        if (is_null($val) || $val instanceof AdSpendOverlapChoice) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'choice'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'choice' => fn(ParseNode $n) => $o->setChoice($n->getEnumValue(AdSpendOverlapChoice::class)),
            'places' => fn(ParseNode $n) => $o->setPlaces($n->getCollectionOfObjectValues([AdSpendPlace::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the places property value. Every place of `overlap` as you read it, in any order.
     * @return array<AdSpendPlace>|null
    */
    public function getPlaces(): ?array {
        $val = $this->getBackingStore()->get('places');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AdSpendPlace::class);
            /** @var array<AdSpendPlace>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'places'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('choice', $this->getChoice());
        $writer->writeCollectionOfObjectValues('places', $this->getPlaces());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the choice property value. What becomes of the given spend.
     * @param AdSpendOverlapChoice|null $value Value to set for the choice property.
    */
    public function setChoice(?AdSpendOverlapChoice $value): void {
        $this->getBackingStore()->set('choice', $value);
    }

    /**
     * Sets the places property value. Every place of `overlap` as you read it, in any order.
     * @param array<AdSpendPlace>|null $value Value to set for the places property.
    */
    public function setPlaces(?array $value): void {
        $this->getBackingStore()->set('places', $value);
    }

}
