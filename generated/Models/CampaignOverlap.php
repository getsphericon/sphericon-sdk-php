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
 * The days more than one origin holds spend of a campaign for, which is added up
*/
class CampaignOverlap implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CampaignOverlap and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CampaignOverlap
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CampaignOverlap {
        return new CampaignOverlap();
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
     * Gets the days property value. Runs of days without a gap
     * @return array<AnalyticsDays>|null
    */
    public function getDays(): ?array {
        $val = $this->getBackingStore()->get('days');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AnalyticsDays::class);
            /** @var array<AnalyticsDays>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'days'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'days' => fn(ParseNode $n) => $o->setDays($n->getCollectionOfObjectValues([AnalyticsDays::class, 'createFromDiscriminatorValue'])),
            'origins' => fn(ParseNode $n) => $o->setOrigins($n->getCollectionOfEnumValues(AdSpendOrigin::class)),
        ];
    }

    /**
     * Gets the origins property value. The origins property
     * @return array<AdSpendOrigin>|null
    */
    public function getOrigins(): ?array {
        $val = $this->getBackingStore()->get('origins');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AdSpendOrigin::class);
            /** @var array<AdSpendOrigin>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'origins'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('days', $this->getDays());
        $writer->writeCollectionOfEnumValues('origins', $this->getOrigins());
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
     * Sets the days property value. Runs of days without a gap
     * @param array<AnalyticsDays>|null $value Value to set for the days property.
    */
    public function setDays(?array $value): void {
        $this->getBackingStore()->set('days', $value);
    }

    /**
     * Sets the origins property value. The origins property
     * @param array<AdSpendOrigin>|null $value Value to set for the origins property.
    */
    public function setOrigins(?array $value): void {
        $this->getBackingStore()->set('origins', $value);
    }

}
