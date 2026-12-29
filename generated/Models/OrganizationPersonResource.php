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
 * One person of the Organization: everything they have in it, and nothing of another. A row with no`userId`, `organizationRole`, `memberships` or `invitations` is an address invited as a Billingmember, a role the console alone gives
*/
class OrganizationPersonResource implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new OrganizationPersonResource and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPersonResource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPersonResource {
        return new OrganizationPersonResource();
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
     * Gets the email property value. The person's address, which tells the rows apart
     * @return string|null
    */
    public function getEmail(): ?string {
        $val = $this->getBackingStore()->get('email');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'email'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'invitations' => fn(ParseNode $n) => $o->setInvitations($n->getCollectionOfObjectValues([OrganizationPersonInvitation::class, 'createFromDiscriminatorValue'])),
            'memberships' => fn(ParseNode $n) => $o->setMemberships($n->getCollectionOfObjectValues([OrganizationMembershipResource::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getObjectValue([OrganizationPersonResource_name::class, 'createFromDiscriminatorValue'])),
            'organizationRole' => fn(ParseNode $n) => $o->setOrganizationRole($n->getEnumValue(OrganizationPersonOrganizationRole::class)),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invitations property value. The Workspaces the person is invited to and has not joined
     * @return array<OrganizationPersonInvitation>|null
    */
    public function getInvitations(): ?array {
        $val = $this->getBackingStore()->get('invitations');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, OrganizationPersonInvitation::class);
            /** @var array<OrganizationPersonInvitation>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'invitations'");
    }

    /**
     * Gets the memberships property value. The Workspaces the person is in, the Deactivated Memberships among them
     * @return array<OrganizationMembershipResource>|null
    */
    public function getMemberships(): ?array {
        $val = $this->getBackingStore()->get('memberships');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, OrganizationMembershipResource::class);
            /** @var array<OrganizationMembershipResource>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'memberships'");
    }

    /**
     * Gets the name property value. The person's name; null for an address that is only invited
     * @return OrganizationPersonResource_name|null
    */
    public function getName(): ?OrganizationPersonResource_name {
        $val = $this->getBackingStore()->get('name');
        if (is_null($val) || $val instanceof OrganizationPersonResource_name) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'name'");
    }

    /**
     * Gets the organizationRole property value. The person's role in the Organization; null for most people
     * @return OrganizationPersonOrganizationRole|null
    */
    public function getOrganizationRole(): ?OrganizationPersonOrganizationRole {
        $val = $this->getBackingStore()->get('organizationRole');
        if (is_null($val) || $val instanceof OrganizationPersonOrganizationRole) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'organizationRole'");
    }

    /**
     * Gets the userId property value. The person's User id, which a Deactivation names; null for an address that is only invited
     * @return EntityId|null
    */
    public function getUserId(): ?EntityId {
        $val = $this->getBackingStore()->get('userId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'userId'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeCollectionOfObjectValues('invitations', $this->getInvitations());
        $writer->writeCollectionOfObjectValues('memberships', $this->getMemberships());
        $writer->writeObjectValue('name', $this->getName());
        $writer->writeEnumValue('organizationRole', $this->getOrganizationRole());
        $writer->writeObjectValue('userId', $this->getUserId());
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
     * Sets the email property value. The person's address, which tells the rows apart
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->getBackingStore()->set('email', $value);
    }

    /**
     * Sets the invitations property value. The Workspaces the person is invited to and has not joined
     * @param array<OrganizationPersonInvitation>|null $value Value to set for the invitations property.
    */
    public function setInvitations(?array $value): void {
        $this->getBackingStore()->set('invitations', $value);
    }

    /**
     * Sets the memberships property value. The Workspaces the person is in, the Deactivated Memberships among them
     * @param array<OrganizationMembershipResource>|null $value Value to set for the memberships property.
    */
    public function setMemberships(?array $value): void {
        $this->getBackingStore()->set('memberships', $value);
    }

    /**
     * Sets the name property value. The person's name; null for an address that is only invited
     * @param OrganizationPersonResource_name|null $value Value to set for the name property.
    */
    public function setName(?OrganizationPersonResource_name $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the organizationRole property value. The person's role in the Organization; null for most people
     * @param OrganizationPersonOrganizationRole|null $value Value to set for the organizationRole property.
    */
    public function setOrganizationRole(?OrganizationPersonOrganizationRole $value): void {
        $this->getBackingStore()->set('organizationRole', $value);
    }

    /**
     * Sets the userId property value. The person's User id, which a Deactivation names; null for an address that is only invited
     * @param EntityId|null $value Value to set for the userId property.
    */
    public function setUserId(?EntityId $value): void {
        $this->getBackingStore()->set('userId', $value);
    }

}
