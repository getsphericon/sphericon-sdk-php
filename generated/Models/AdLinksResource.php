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
 * The link suffixes of the ad platforms, and whether visits tagged by them arrive
*/
class AdLinksResource implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdLinksResource and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdLinksResource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdLinksResource {
        return new AdLinksResource();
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
            'lastTaggedAt' => fn(ParseNode $n) => $o->setLastTaggedAt($n->getObjectValue([Timestamp::class, 'createFromDiscriminatorValue'])),
            'links' => fn(ParseNode $n) => $o->setLinks($n->getCollectionOfObjectValues([AdLink::class, 'createFromDiscriminatorValue'])),
            'period' => fn(ParseNode $n) => $o->setPeriod($n->getObjectValue([AnalyticsDays::class, 'createFromDiscriminatorValue'])),
            'untagged' => fn(ParseNode $n) => $o->setUntagged($n->getCollectionOfObjectValues([UntaggedPaidVisits::class, 'createFromDiscriminatorValue'])),
            'untaggedVisits' => fn(ParseNode $n) => $o->setUntaggedVisits($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the lastTaggedAt property value. When the last visit of the period with a `utm_id` came; null when none did
     * @return Timestamp|null
    */
    public function getLastTaggedAt(): ?Timestamp {
        $val = $this->getBackingStore()->get('lastTaggedAt');
        if (is_null($val) || $val instanceof Timestamp) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastTaggedAt'");
    }

    /**
     * Gets the links property value. The links property
     * @return array<AdLink>|null
    */
    public function getLinks(): ?array {
        $val = $this->getBackingStore()->get('links');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AdLink::class);
            /** @var array<AdLink>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'links'");
    }

    /**
     * Gets the period property value. The Report days the arrivals are read over: the last 30
     * @return AnalyticsDays|null
    */
    public function getPeriod(): ?AnalyticsDays {
        $val = $this->getBackingStore()->get('period');
        if (is_null($val) || $val instanceof AnalyticsDays) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'period'");
    }

    /**
     * Gets the untagged property value. The largest groups of them, 20 at most
     * @return array<UntaggedPaidVisits>|null
    */
    public function getUntagged(): ?array {
        $val = $this->getBackingStore()->get('untagged');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, UntaggedPaidVisits::class);
            /** @var array<UntaggedPaidVisits>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'untagged'");
    }

    /**
     * Gets the untaggedVisits property value. The paid visits of the period that came without a `utm_id`
     * @return int|null
    */
    public function getUntaggedVisits(): ?int {
        $val = $this->getBackingStore()->get('untaggedVisits');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'untaggedVisits'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('lastTaggedAt', $this->getLastTaggedAt());
        $writer->writeCollectionOfObjectValues('links', $this->getLinks());
        $writer->writeObjectValue('period', $this->getPeriod());
        $writer->writeCollectionOfObjectValues('untagged', $this->getUntagged());
        $writer->writeIntegerValue('untaggedVisits', $this->getUntaggedVisits());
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
     * Sets the lastTaggedAt property value. When the last visit of the period with a `utm_id` came; null when none did
     * @param Timestamp|null $value Value to set for the lastTaggedAt property.
    */
    public function setLastTaggedAt(?Timestamp $value): void {
        $this->getBackingStore()->set('lastTaggedAt', $value);
    }

    /**
     * Sets the links property value. The links property
     * @param array<AdLink>|null $value Value to set for the links property.
    */
    public function setLinks(?array $value): void {
        $this->getBackingStore()->set('links', $value);
    }

    /**
     * Sets the period property value. The Report days the arrivals are read over: the last 30
     * @param AnalyticsDays|null $value Value to set for the period property.
    */
    public function setPeriod(?AnalyticsDays $value): void {
        $this->getBackingStore()->set('period', $value);
    }

    /**
     * Sets the untagged property value. The largest groups of them, 20 at most
     * @param array<UntaggedPaidVisits>|null $value Value to set for the untagged property.
    */
    public function setUntagged(?array $value): void {
        $this->getBackingStore()->set('untagged', $value);
    }

    /**
     * Sets the untaggedVisits property value. The paid visits of the period that came without a `utm_id`
     * @param int|null $value Value to set for the untaggedVisits property.
    */
    public function setUntaggedVisits(?int $value): void {
        $this->getBackingStore()->set('untaggedVisits', $value);
    }

}
