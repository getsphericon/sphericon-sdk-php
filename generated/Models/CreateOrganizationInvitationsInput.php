<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Addresses to invite into several Workspaces of the Organization at once
*/
class CreateOrganizationInvitationsInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CreateOrganizationInvitationsInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateOrganizationInvitationsInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateOrganizationInvitationsInput {
        return new CreateOrganizationInvitationsInput();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the emails property value. The addresses to invite
     * @return array<string>|null
    */
    public function getEmails(): ?array {
        $val = $this->getBackingStore()->get('emails');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'emails'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'emails' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setEmails($val);
            },
            'workspaces' => fn(ParseNode $n) => $o->setWorkspaces($n->getCollectionOfObjectValues([OrganizationInvitationWorkspaceInput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the workspaces property value. The Workspaces, with a Role in each. A Workspace named twice counts once
     * @return array<OrganizationInvitationWorkspaceInput>|null
    */
    public function getWorkspaces(): ?array {
        $val = $this->getBackingStore()->get('workspaces');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, OrganizationInvitationWorkspaceInput::class);
            /** @var array<OrganizationInvitationWorkspaceInput>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'workspaces'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('emails', $this->getEmails());
        $writer->writeCollectionOfObjectValues('workspaces', $this->getWorkspaces());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the emails property value. The addresses to invite
     * @param array<string>|null $value Value to set for the emails property.
    */
    public function setEmails(?array $value): void {
        $this->getBackingStore()->set('emails', $value);
    }

    /**
     * Sets the workspaces property value. The Workspaces, with a Role in each. A Workspace named twice counts once
     * @param array<OrganizationInvitationWorkspaceInput>|null $value Value to set for the workspaces property.
    */
    public function setWorkspaces(?array $value): void {
        $this->getBackingStore()->set('workspaces', $value);
    }

}
