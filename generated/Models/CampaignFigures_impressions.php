<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * Composed type wrapper for classes CampaignFigures_impressionsMember1, int
*/
class CampaignFigures_impressions implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CampaignFigures_impressions and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CampaignFigures_impressions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CampaignFigures_impressions {
        $result = new CampaignFigures_impressions();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInt64($parseNode->getIntegerValue());
        } else {
            $result->setCampaignFiguresImpressionsMember1(new CampaignFigures_impressionsMember1());
        }
        return $result;
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the CampaignFigures_impressionsMember1 property value. Composed type representation for type CampaignFigures_impressionsMember1
     * @return CampaignFigures_impressionsMember1|null
    */
    public function getCampaignFiguresImpressionsMember1(): ?CampaignFigures_impressionsMember1 {
        $val = $this->getBackingStore()->get('campaignFigures_impressionsMember1');
        if (is_null($val) || $val instanceof CampaignFigures_impressionsMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignFigures_impressionsMember1'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCampaignFiguresImpressionsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCampaignFiguresImpressionsMember1());
        }
        return [];
    }

    /**
     * Gets the int64 property value. Composed type representation for type int
     * @return int|null
    */
    public function getInt64(): ?int {
        $val = $this->getBackingStore()->get('int64');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'int64'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInt64() !== null) {
            $writer->writeIntegerValue(null, $this->getInt64());
        } else {
            $writer->writeObjectValue(null, $this->getCampaignFiguresImpressionsMember1());
        }
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the CampaignFigures_impressionsMember1 property value. Composed type representation for type CampaignFigures_impressionsMember1
     * @param CampaignFigures_impressionsMember1|null $value Value to set for the CampaignFigures_impressionsMember1 property.
    */
    public function setCampaignFiguresImpressionsMember1(?CampaignFigures_impressionsMember1 $value): void {
        $this->getBackingStore()->set('campaignFigures_impressionsMember1', $value);
    }

    /**
     * Sets the int64 property value. Composed type representation for type int
     * @param int|null $value Value to set for the int64 property.
    */
    public function setInt64(?int $value): void {
        $this->getBackingStore()->set('int64', $value);
    }

}
