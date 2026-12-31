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
 * Composed type wrapper for classes AdSpendResource_campaignNameMember1, string
*/
class AdSpendResource_campaignName implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendResource_campaignName and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendResource_campaignName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendResource_campaignName {
        $result = new AdSpendResource_campaignName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAdSpendResourceCampaignNameMember1(new AdSpendResource_campaignNameMember1());
        }
        return $result;
    }

    /**
     * Gets the AdSpendResource_campaignNameMember1 property value. Composed type representation for type AdSpendResource_campaignNameMember1
     * @return AdSpendResource_campaignNameMember1|null
    */
    public function getAdSpendResourceCampaignNameMember1(): ?AdSpendResource_campaignNameMember1 {
        $val = $this->getBackingStore()->get('adSpendResource_campaignNameMember1');
        if (is_null($val) || $val instanceof AdSpendResource_campaignNameMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'adSpendResource_campaignNameMember1'");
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
        if ($this->getAdSpendResourceCampaignNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAdSpendResourceCampaignNameMember1());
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
            $writer->writeObjectValue(null, $this->getAdSpendResourceCampaignNameMember1());
        }
    }

    /**
     * Sets the AdSpendResource_campaignNameMember1 property value. Composed type representation for type AdSpendResource_campaignNameMember1
     * @param AdSpendResource_campaignNameMember1|null $value Value to set for the AdSpendResource_campaignNameMember1 property.
    */
    public function setAdSpendResourceCampaignNameMember1(?AdSpendResource_campaignNameMember1 $value): void {
        $this->getBackingStore()->set('adSpendResource_campaignNameMember1', $value);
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
