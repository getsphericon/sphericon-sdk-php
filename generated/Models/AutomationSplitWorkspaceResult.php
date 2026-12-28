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
 * One Result of the Workspace's list over the paths of a Split (ADR 0404). It counts Events, notcredited clicks: the live Events the Result's matcher selects, by a person, that had their Contactwhen they were recorded, within the Conversion window after the enrollment left the Split,whatever the enrollment did afterwards. An Event loaded as history, one linked to its Contactlater and an order Event of the tracker count for no path, so the figure may differ from theSummary's
*/
class AutomationSplitWorkspaceResult implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AutomationSplitWorkspaceResult and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationSplitWorkspaceResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationSplitWorkspaceResult {
        return new AutomationSplitWorkspaceResult();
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
     * Gets the comparisons property value. Each path other than the first against it
     * @return array<WorkspaceResultComparison>|null
    */
    public function getComparisons(): ?array {
        $val = $this->getBackingStore()->get('comparisons');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WorkspaceResultComparison::class);
            /** @var array<WorkspaceResultComparison>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'comparisons'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'comparisons' => fn(ParseNode $n) => $o->setComparisons($n->getCollectionOfObjectValues([WorkspaceResultComparison::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'paths' => fn(ParseNode $n) => $o->setPaths($n->getCollectionOfObjectValues([AutomationSplitResultPath::class, 'createFromDiscriminatorValue'])),
            'resultId' => fn(ParseNode $n) => $o->setResultId($n->getStringValue()),
        ];
    }

    /**
     * Gets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
     * @return string|null
    */
    public function getName(): ?string {
        $val = $this->getBackingStore()->get('name');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'name'");
    }

    /**
     * Gets the paths property value. The Split's paths in order, the control first
     * @return array<AutomationSplitResultPath>|null
    */
    public function getPaths(): ?array {
        $val = $this->getBackingStore()->get('paths');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AutomationSplitResultPath::class);
            /** @var array<AutomationSplitResultPath>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'paths'");
    }

    /**
     * Gets the resultId property value. An id: a decimal string
     * @return string|null
    */
    public function getResultId(): ?string {
        $val = $this->getBackingStore()->get('resultId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'resultId'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('comparisons', $this->getComparisons());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('paths', $this->getPaths());
        $writer->writeStringValue('resultId', $this->getResultId());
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
     * Sets the comparisons property value. Each path other than the first against it
     * @param array<WorkspaceResultComparison>|null $value Value to set for the comparisons property.
    */
    public function setComparisons(?array $value): void {
        $this->getBackingStore()->set('comparisons', $value);
    }

    /**
     * Sets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the paths property value. The Split's paths in order, the control first
     * @param array<AutomationSplitResultPath>|null $value Value to set for the paths property.
    */
    public function setPaths(?array $value): void {
        $this->getBackingStore()->set('paths', $value);
    }

    /**
     * Sets the resultId property value. An id: a decimal string
     * @param string|null $value Value to set for the resultId property.
    */
    public function setResultId(?string $value): void {
        $this->getBackingStore()->set('resultId', $value);
    }

}
