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
 * A place that holds ad spend of the same campaigns and days.
*/
class AdSpendOverlap implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendOverlap and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendOverlap
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendOverlap {
        return new AdSpendOverlap();
    }

    /**
     * Gets the accountId property value. The ad account; null for the rows of none.
     * @return AdSpendOverlap_accountId|null
    */
    public function getAccountId(): ?AdSpendOverlap_accountId {
        $val = $this->getBackingStore()->get('accountId');
        if (is_null($val) || $val instanceof AdSpendOverlap_accountId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'accountId'");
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
     * Gets the campaigns property value. The first campaigns, by name, or by id where there is none.
     * @return array<string>|null
    */
    public function getCampaigns(): ?array {
        $val = $this->getBackingStore()->get('campaigns');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaigns'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accountId' => fn(ParseNode $n) => $o->setAccountId($n->getObjectValue([AdSpendOverlap_accountId::class, 'createFromDiscriminatorValue'])),
            'campaigns' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCampaigns($val);
            },
            'moreCampaigns' => fn(ParseNode $n) => $o->setMoreCampaigns($n->getIntegerValue()),
            'origin' => fn(ParseNode $n) => $o->setOrigin($n->getEnumValue(AdSpendOrigin::class)),
        ];
    }

    /**
     * Gets the moreCampaigns property value. How many campaigns there are beyond those.
     * @return int|null
    */
    public function getMoreCampaigns(): ?int {
        $val = $this->getBackingStore()->get('moreCampaigns');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'moreCampaigns'");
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
        $writer->writeCollectionOfPrimitiveValues('campaigns', $this->getCampaigns());
        $writer->writeIntegerValue('moreCampaigns', $this->getMoreCampaigns());
        $writer->writeEnumValue('origin', $this->getOrigin());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountId property value. The ad account; null for the rows of none.
     * @param AdSpendOverlap_accountId|null $value Value to set for the accountId property.
    */
    public function setAccountId(?AdSpendOverlap_accountId $value): void {
        $this->getBackingStore()->set('accountId', $value);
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
     * Sets the campaigns property value. The first campaigns, by name, or by id where there is none.
     * @param array<string>|null $value Value to set for the campaigns property.
    */
    public function setCampaigns(?array $value): void {
        $this->getBackingStore()->set('campaigns', $value);
    }

    /**
     * Sets the moreCampaigns property value. How many campaigns there are beyond those.
     * @param int|null $value Value to set for the moreCampaigns property.
    */
    public function setMoreCampaigns(?int $value): void {
        $this->getBackingStore()->set('moreCampaigns', $value);
    }

    /**
     * Sets the origin property value. Who gave it.
     * @param AdSpendOrigin|null $value Value to set for the origin property.
    */
    public function setOrigin(?AdSpendOrigin $value): void {
        $this->getBackingStore()->set('origin', $value);
    }

}
