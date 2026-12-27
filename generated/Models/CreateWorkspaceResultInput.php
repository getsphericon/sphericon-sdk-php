<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * Request body for adding a Result, which goes after the others
*/
class CreateWorkspaceResultInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CreateWorkspaceResultInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateWorkspaceResultInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateWorkspaceResultInput {
        return new CreateWorkspaceResultInput();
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
            'matcher' => fn(ParseNode $n) => $o->setMatcher($n->getObjectValue([ResultMatcherInput::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
        ];
    }

    /**
     * Gets the matcher property value. The Events the Result counts: an Event action, narrowed if wanted by a `filter` on the Event'sproperties. A customer action may be one the Workspace has not recorded yet. A click, an open, adelivery, a reply and any other Event about a message cannot be a Result. An order Event of thetracker is never counted.
     * @return ResultMatcherInput|null
    */
    public function getMatcher(): ?ResultMatcherInput {
        $val = $this->getBackingStore()->get('matcher');
        if (is_null($val) || $val instanceof ResultMatcherInput) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'matcher'");
    }

    /**
     * Gets the name property value. The name a report shows the Result under; unique within the list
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('matcher', $this->getMatcher());
        $writer->writeStringValue('name', $this->getName());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the matcher property value. The Events the Result counts: an Event action, narrowed if wanted by a `filter` on the Event'sproperties. A customer action may be one the Workspace has not recorded yet. A click, an open, adelivery, a reply and any other Event about a message cannot be a Result. An order Event of thetracker is never counted.
     * @param ResultMatcherInput|null $value Value to set for the matcher property.
    */
    public function setMatcher(?ResultMatcherInput $value): void {
        $this->getBackingStore()->set('matcher', $value);
    }

    /**
     * Sets the name property value. The name a report shows the Result under; unique within the list
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

}
