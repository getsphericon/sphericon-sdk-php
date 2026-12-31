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
 * Composed type wrapper for classes AdSpendResource_campaignIdMember1, string
*/
class AdSpendResource_campaignId implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendResource_campaignId and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendResource_campaignId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendResource_campaignId {
        $result = new AdSpendResource_campaignId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAdSpendResourceCampaignIdMember1(new AdSpendResource_campaignIdMember1());
        }
        return $result;
    }

    /**
     * Gets the AdSpendResource_campaignIdMember1 property value. Composed type representation for type AdSpendResource_campaignIdMember1
     * @return AdSpendResource_campaignIdMember1|null
    */
    public function getAdSpendResourceCampaignIdMember1(): ?AdSpendResource_campaignIdMember1 {
        $val = $this->getBackingStore()->get('adSpendResource_campaignIdMember1');
        if (is_null($val) || $val instanceof AdSpendResource_campaignIdMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'adSpendResource_campaignIdMember1'");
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
        if ($this->getAdSpendResourceCampaignIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAdSpendResourceCampaignIdMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        $val = $this->getBackingStore()->get('string');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'string'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getAdSpendResourceCampaignIdMember1());
        }
    }

    /**
     * Sets the AdSpendResource_campaignIdMember1 property value. Composed type representation for type AdSpendResource_campaignIdMember1
     * @param AdSpendResource_campaignIdMember1|null $value Value to set for the AdSpendResource_campaignIdMember1 property.
    */
    public function setAdSpendResourceCampaignIdMember1(?AdSpendResource_campaignIdMember1 $value): void {
        $this->getBackingStore()->set('adSpendResource_campaignIdMember1', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->getBackingStore()->set('string', $value);
    }

}
