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
 * What a person approves when they schedule or send a broadcast (ADR 0132, ADR 0272): who wrote it since it was last scheduled or sent, who last changed its segment, how many recipients it would take and every reason Schedule would refuse it now. It is answered for any broadcast that can be read, ready or not, and sends nothing.
*/
class BroadcastReview implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new BroadcastReview and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BroadcastReview
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BroadcastReview {
        return new BroadcastReview();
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
     * Gets the authors property value. Every author of a change to the broadcast since it was last scheduled or sent, earliest first
     * @return array<Author>|null
    */
    public function getAuthors(): ?array {
        $val = $this->getBackingStore()->get('authors');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, Author::class);
            /** @var array<Author>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'authors'");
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
            'authors' => fn(ParseNode $n) => $o->setAuthors($n->getCollectionOfObjectValues([Author::class, 'createFromDiscriminatorValue'])),
            'hosts' => fn(ParseNode $n) => $o->setHosts($n->getCollectionOfObjectValues([ReviewHost::class, 'createFromDiscriminatorValue'])),
            'leftOutUnverified' => fn(ParseNode $n) => $o->setLeftOutUnverified($n->getIntegerValue()),
            'recipients' => fn(ParseNode $n) => $o->setRecipients($n->getIntegerValue()),
            'refusals' => fn(ParseNode $n) => $o->setRefusals($n->getCollectionOfObjectValues([ReviewRefusal::class, 'createFromDiscriminatorValue'])),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getIntegerValue()),
            'sampleSize' => fn(ParseNode $n) => $o->setSampleSize($n->getObjectValue([SplitTestSampleSize::class, 'createFromDiscriminatorValue'])),
            'segmentAuthor' => fn(ParseNode $n) => $o->setSegmentAuthor($n->getObjectValue([Author::class, 'createFromDiscriminatorValue'])),
            'segmentVersion' => fn(ParseNode $n) => $o->setSegmentVersion($n->getIntegerValue()),
            'testRecipients' => fn(ParseNode $n) => $o->setTestRecipients($n->getIntegerValue()),
            'warnings' => fn(ParseNode $n) => $o->setWarnings($n->getCollectionOfObjectValues([ReviewWarning::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the hosts property value. Every host the broadcast's links and images reach, each once and by name, then the links whose host is decided per recipient
     * @return array<ReviewHost>|null
    */
    public function getHosts(): ?array {
        $val = $this->getBackingStore()->get('hosts');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ReviewHost::class);
            /** @var array<ReviewHost>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'hosts'");
    }

    /**
     * Gets the leftOutUnverified property value. How many contacts of the segment are left out of `recipients` for one reason alone: their email address is not a Verified address (ADR 0428). A contact left out for an earlier reason, such as an opt-out, is not in it. Absent when nobody is, and on a channel other than email
     * @return int|null
    */
    public function getLeftOutUnverified(): ?int {
        $val = $this->getBackingStore()->get('leftOutUnverified');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'leftOutUnverified'");
    }

    /**
     * Gets the recipients property value. The recipients the broadcast would take now, the count Schedule answers (ADR 0149): absent while no audience is chosen or the audience cannot be counted
     * @return int|null
    */
    public function getRecipients(): ?int {
        $val = $this->getBackingStore()->get('recipients');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'recipients'");
    }

    /**
     * Gets the refusals property value. Every reason Schedule and Send would refuse the broadcast now, each with the code Schedule refuses with; empty for a broadcast that is ready
     * @return array<ReviewRefusal>|null
    */
    public function getRefusals(): ?array {
        $val = $this->getBackingStore()->get('refusals');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ReviewRefusal::class);
            /** @var array<ReviewRefusal>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'refusals'");
    }

    /**
     * Gets the revision property value. The broadcast's revision the review was computed on (ADR 0119): Schedule and Send name the revision they approve
     * @return int|null
    */
    public function getRevision(): ?int {
        $val = $this->getBackingStore()->get('revision');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'revision'");
    }

    /**
     * Gets the sampleSize property value. The size of a Split test's groups; absent for a broadcast that is no Split test or has no countable audience
     * @return SplitTestSampleSize|null
    */
    public function getSampleSize(): ?SplitTestSampleSize {
        $val = $this->getBackingStore()->get('sampleSize');
        if (is_null($val) || $val instanceof SplitTestSampleSize) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'sampleSize'");
    }

    /**
     * Gets the segmentAuthor property value. Who last changed the segment the broadcast is sent to: its author with the latest write. Absent while no segment is chosen or when nobody wrote the segment
     * @return Author|null
    */
    public function getSegmentAuthor(): ?Author {
        $val = $this->getBackingStore()->get('segmentAuthor');
        if (is_null($val) || $val instanceof Author) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'segmentAuthor'");
    }

    /**
     * Gets the segmentVersion property value. The version of the segment `recipients` was counted on, the one Schedule would pin (ADR 0316): absent while no segment is chosen
     * @return int|null
    */
    public function getSegmentVersion(): ?int {
        $val = $this->getBackingStore()->get('segmentVersion');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'segmentVersion'");
    }

    /**
     * Gets the testRecipients property value. Of `recipients`, how many the test share of a Split test would take; absent for a broadcast that is no Split test
     * @return int|null
    */
    public function getTestRecipients(): ?int {
        $val = $this->getBackingStore()->get('testRecipients');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'testRecipients'");
    }

    /**
     * Gets the warnings property value. Everything the broadcast would go out with that deserves a look and blocks nothing (ADR 0272): the content checks of an email, the send cap or the Provider limit, a jump in the sending domain's volume. Empty for a broadcast with none, and always for a channel other than email beyond the send cap, the Provider limit and the Variants of a Split test
     * @return array<ReviewWarning>|null
    */
    public function getWarnings(): ?array {
        $val = $this->getBackingStore()->get('warnings');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ReviewWarning::class);
            /** @var array<ReviewWarning>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'warnings'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('authors', $this->getAuthors());
        $writer->writeCollectionOfObjectValues('hosts', $this->getHosts());
        $writer->writeIntegerValue('leftOutUnverified', $this->getLeftOutUnverified());
        $writer->writeIntegerValue('recipients', $this->getRecipients());
        $writer->writeCollectionOfObjectValues('refusals', $this->getRefusals());
        $writer->writeIntegerValue('revision', $this->getRevision());
        $writer->writeObjectValue('sampleSize', $this->getSampleSize());
        $writer->writeObjectValue('segmentAuthor', $this->getSegmentAuthor());
        $writer->writeIntegerValue('segmentVersion', $this->getSegmentVersion());
        $writer->writeIntegerValue('testRecipients', $this->getTestRecipients());
        $writer->writeCollectionOfObjectValues('warnings', $this->getWarnings());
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
     * Sets the authors property value. Every author of a change to the broadcast since it was last scheduled or sent, earliest first
     * @param array<Author>|null $value Value to set for the authors property.
    */
    public function setAuthors(?array $value): void {
        $this->getBackingStore()->set('authors', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the hosts property value. Every host the broadcast's links and images reach, each once and by name, then the links whose host is decided per recipient
     * @param array<ReviewHost>|null $value Value to set for the hosts property.
    */
    public function setHosts(?array $value): void {
        $this->getBackingStore()->set('hosts', $value);
    }

    /**
     * Sets the leftOutUnverified property value. How many contacts of the segment are left out of `recipients` for one reason alone: their email address is not a Verified address (ADR 0428). A contact left out for an earlier reason, such as an opt-out, is not in it. Absent when nobody is, and on a channel other than email
     * @param int|null $value Value to set for the leftOutUnverified property.
    */
    public function setLeftOutUnverified(?int $value): void {
        $this->getBackingStore()->set('leftOutUnverified', $value);
    }

    /**
     * Sets the recipients property value. The recipients the broadcast would take now, the count Schedule answers (ADR 0149): absent while no audience is chosen or the audience cannot be counted
     * @param int|null $value Value to set for the recipients property.
    */
    public function setRecipients(?int $value): void {
        $this->getBackingStore()->set('recipients', $value);
    }

    /**
     * Sets the refusals property value. Every reason Schedule and Send would refuse the broadcast now, each with the code Schedule refuses with; empty for a broadcast that is ready
     * @param array<ReviewRefusal>|null $value Value to set for the refusals property.
    */
    public function setRefusals(?array $value): void {
        $this->getBackingStore()->set('refusals', $value);
    }

    /**
     * Sets the revision property value. The broadcast's revision the review was computed on (ADR 0119): Schedule and Send name the revision they approve
     * @param int|null $value Value to set for the revision property.
    */
    public function setRevision(?int $value): void {
        $this->getBackingStore()->set('revision', $value);
    }

    /**
     * Sets the sampleSize property value. The size of a Split test's groups; absent for a broadcast that is no Split test or has no countable audience
     * @param SplitTestSampleSize|null $value Value to set for the sampleSize property.
    */
    public function setSampleSize(?SplitTestSampleSize $value): void {
        $this->getBackingStore()->set('sampleSize', $value);
    }

    /**
     * Sets the segmentAuthor property value. Who last changed the segment the broadcast is sent to: its author with the latest write. Absent while no segment is chosen or when nobody wrote the segment
     * @param Author|null $value Value to set for the segmentAuthor property.
    */
    public function setSegmentAuthor(?Author $value): void {
        $this->getBackingStore()->set('segmentAuthor', $value);
    }

    /**
     * Sets the segmentVersion property value. The version of the segment `recipients` was counted on, the one Schedule would pin (ADR 0316): absent while no segment is chosen
     * @param int|null $value Value to set for the segmentVersion property.
    */
    public function setSegmentVersion(?int $value): void {
        $this->getBackingStore()->set('segmentVersion', $value);
    }

    /**
     * Sets the testRecipients property value. Of `recipients`, how many the test share of a Split test would take; absent for a broadcast that is no Split test
     * @param int|null $value Value to set for the testRecipients property.
    */
    public function setTestRecipients(?int $value): void {
        $this->getBackingStore()->set('testRecipients', $value);
    }

    /**
     * Sets the warnings property value. Everything the broadcast would go out with that deserves a look and blocks nothing (ADR 0272): the content checks of an email, the send cap or the Provider limit, a jump in the sending domain's volume. Empty for a broadcast with none, and always for a channel other than email beyond the send cap, the Provider limit and the Variants of a Split test
     * @param array<ReviewWarning>|null $value Value to set for the warnings property.
    */
    public function setWarnings(?array $value): void {
        $this->getBackingStore()->set('warnings', $value);
    }

}
