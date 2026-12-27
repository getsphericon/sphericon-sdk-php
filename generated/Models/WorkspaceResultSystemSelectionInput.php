<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class WorkspaceResultSystemSelectionInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WorkspaceResultSystemSelectionInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkspaceResultSystemSelectionInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkspaceResultSystemSelectionInput {
        return new WorkspaceResultSystemSelectionInput();
    }

    /**
     * Gets the action property value. System Event actions that may be a Result on at least one Channel (ADR 0404): those a goal mayname, less every Event about a message.
     * @return WorkspaceResultAction|null
    */
    public function getAction(): ?WorkspaceResultAction {
        $val = $this->getBackingStore()->get('action');
        if (is_null($val) || $val instanceof WorkspaceResultAction) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'action'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the channels property value. The channels property
     * @return array<ChannelStateChannel>|null
    */
    public function getChannels(): ?array {
        $val = $this->getBackingStore()->get('channels');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ChannelStateChannel::class);
            /** @var array<ChannelStateChannel>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channels'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(WorkspaceResultAction::class)),
            'channels' => fn(ParseNode $n) => $o->setChannels($n->getCollectionOfEnumValues(ChannelStateChannel::class)),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(WorkspaceResultSystemSelectionInput_kind::class)),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return WorkspaceResultSystemSelectionInput_kind|null
    */
    public function getKind(): ?WorkspaceResultSystemSelectionInput_kind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof WorkspaceResultSystemSelectionInput_kind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeCollectionOfEnumValues('channels', $this->getChannels());
        $writer->writeEnumValue('kind', $this->getKind());
    }

    /**
     * Sets the action property value. System Event actions that may be a Result on at least one Channel (ADR 0404): those a goal mayname, less every Event about a message.
     * @param WorkspaceResultAction|null $value Value to set for the action property.
    */
    public function setAction(?WorkspaceResultAction $value): void {
        $this->getBackingStore()->set('action', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the channels property value. The channels property
     * @param array<ChannelStateChannel>|null $value Value to set for the channels property.
    */
    public function setChannels(?array $value): void {
        $this->getBackingStore()->set('channels', $value);
    }

    /**
     * Sets the kind property value. The kind property
     * @param WorkspaceResultSystemSelectionInput_kind|null $value Value to set for the kind property.
    */
    public function setKind(?WorkspaceResultSystemSelectionInput_kind $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

}
