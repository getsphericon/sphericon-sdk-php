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
 * What an invite came to: one Invitation for each address invited somewhere, and each Workspace anaddress was skipped for
*/
class CreatedOrganizationInvitations implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CreatedOrganizationInvitations and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreatedOrganizationInvitations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreatedOrganizationInvitations {
        return new CreatedOrganizationInvitations();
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
            'invitations' => fn(ParseNode $n) => $o->setInvitations($n->getCollectionOfObjectValues([OrganizationInvitationResource::class, 'createFromDiscriminatorValue'])),
            'skipped' => fn(ParseNode $n) => $o->setSkipped($n->getCollectionOfObjectValues([OrganizationSkippedInvitation::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invitations property value. The invitations property
     * @return array<OrganizationInvitationResource>|null
    */
    public function getInvitations(): ?array {
        $val = $this->getBackingStore()->get('invitations');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, OrganizationInvitationResource::class);
            /** @var array<OrganizationInvitationResource>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'invitations'");
    }

    /**
     * Gets the skipped property value. The skipped property
     * @return array<OrganizationSkippedInvitation>|null
    */
    public function getSkipped(): ?array {
        $val = $this->getBackingStore()->get('skipped');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, OrganizationSkippedInvitation::class);
            /** @var array<OrganizationSkippedInvitation>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'skipped'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('invitations', $this->getInvitations());
        $writer->writeCollectionOfObjectValues('skipped', $this->getSkipped());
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
     * Sets the invitations property value. The invitations property
     * @param array<OrganizationInvitationResource>|null $value Value to set for the invitations property.
    */
    public function setInvitations(?array $value): void {
        $this->getBackingStore()->set('invitations', $value);
    }

    /**
     * Sets the skipped property value. The skipped property
     * @param array<OrganizationSkippedInvitation>|null $value Value to set for the skipped property.
    */
    public function setSkipped(?array $value): void {
        $this->getBackingStore()->set('skipped', $value);
    }

}
