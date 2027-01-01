<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * A place that spend was given in, as `overlap` names it.
*/
class AdSpendPlace implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendPlace and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendPlace
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendPlace {
        return new AdSpendPlace();
    }

    /**
     * Gets the accountId property value. The ad account; null for the rows of none.
     * @return AdPlatformId|null
    */
    public function getAccountId(): ?AdPlatformId {
        $val = $this->getBackingStore()->get('accountId');
        if (is_null($val) || $val instanceof AdPlatformId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'accountId'");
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
            'accountId' => fn(ParseNode $n) => $o->setAccountId($n->getObjectValue([AdPlatformId::class, 'createFromDiscriminatorValue'])),
            'origin' => fn(ParseNode $n) => $o->setOrigin($n->getEnumValue(AdSpendOrigin::class)),
        ];
    }

    /**
     * Gets the origin property value. Who gave it.
     * @return AdSpendOrigin|null
    */
    public function getOrigin(): ?AdSpendOrigin {
        $val = $this->getBackingStore()->get('origin');
        if (is_null($val) || $val instanceof AdSpendOrigin) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'origin'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('accountId', $this->getAccountId());
        $writer->writeEnumValue('origin', $this->getOrigin());
    }

    /**
     * Sets the accountId property value. The ad account; null for the rows of none.
     * @param AdPlatformId|null $value Value to set for the accountId property.
    */
    public function setAccountId(?AdPlatformId $value): void {
        $this->getBackingStore()->set('accountId', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the origin property value. Who gave it.
     * @param AdSpendOrigin|null $value Value to set for the origin property.
    */
    public function setOrigin(?AdSpendOrigin $value): void {
        $this->getBackingStore()->set('origin', $value);
    }

}
