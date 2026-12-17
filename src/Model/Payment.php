<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 *
 * Author: Dimitri BOUTEILLE <bonjour@dimitri-bouteille.fr>
 */

namespace Dbout\DendreoSdk\Model;

use ArrayAccess;
use JsonSerializable;
use InvalidArgumentException;
use ReturnTypeWillChange;
use Dbout\DendreoSdk\ObjectSerializer;

/**
 * Payment Class Doc Comment
 *
 * Generated from the Dendreo OpenAPI specification, do not edit manually.
 *
 * @package  Dbout\DendreoSdk
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class Payment implements ModelInterface, ArrayAccess, JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static string $openAPIModelName = 'Payment';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var array<string, string>
      */
    protected static array $openAPITypes = [
        'id' => 'int',
        'centre_id' => 'int',
        'facture_id' => 'int',
        'emetteur_type' => 'string',
        'emetteur_id' => 'int',
        'date' => '\DateTime',
        'method' => 'string',
        'reference' => 'string',
        'amount' => 'float',
        'deposit' => 'float',
        'account_id' => 'int',
        'external_payment' => 'bool',
        'num_dossier_cpf' => 'string',
        'date_rattachement_facture' => 'string',
        'created_at' => '\DateTime',
        'updated_at' => '\DateTime'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var array<string, string|null>
      */
    protected static array $openAPIFormats = [
        'id' => null,
        'centre_id' => null,
        'facture_id' => null,
        'emetteur_type' => null,
        'emetteur_id' => null,
        'date' => 'date',
        'method' => null,
        'reference' => null,
        'amount' => null,
        'deposit' => null,
        'account_id' => null,
        'external_payment' => null,
        'num_dossier_cpf' => null,
        'date_rattachement_facture' => null,
        'created_at' => 'date-time',
        'updated_at' => 'date-time'
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var array<string, bool>
      */
    protected static array $openAPINullables = [
        'id' => false,
        'centre_id' => true,
        'facture_id' => true,
        'emetteur_type' => false,
        'emetteur_id' => true,
        'date' => true,
        'method' => true,
        'reference' => false,
        'amount' => true,
        'deposit' => true,
        'account_id' => true,
        'external_payment' => false,
        'num_dossier_cpf' => false,
        'date_rattachement_facture' => false,
        'created_at' => true,
        'updated_at' => true
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var array<string, bool>
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array<string, string>
     */
    public static function openAPITypes(): array
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array<string, string>
     */
    public static function openAPIFormats(): array
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array<string, bool>
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return array<string, bool>
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param array<string, bool> $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var array<string, string>
     */
    protected static array $attributeMap = [
        'id' => 'id',
        'centre_id' => 'centre_id',
        'facture_id' => 'facture_id',
        'emetteur_type' => 'emetteur_type',
        'emetteur_id' => 'emetteur_id',
        'date' => 'date',
        'method' => 'method',
        'reference' => 'reference',
        'amount' => 'amount',
        'deposit' => 'deposit',
        'account_id' => 'account_id',
        'external_payment' => 'external_payment',
        'num_dossier_cpf' => 'num_dossier_cpf',
        'date_rattachement_facture' => 'date_rattachement_facture',
        'created_at' => 'created_at',
        'updated_at' => 'updated_at'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'centre_id' => 'setCentreId',
        'facture_id' => 'setFactureId',
        'emetteur_type' => 'setEmetteurType',
        'emetteur_id' => 'setEmetteurId',
        'date' => 'setDate',
        'method' => 'setMethod',
        'reference' => 'setReference',
        'amount' => 'setAmount',
        'deposit' => 'setDeposit',
        'account_id' => 'setAccountId',
        'external_payment' => 'setExternalPayment',
        'num_dossier_cpf' => 'setNumDossierCpf',
        'date_rattachement_facture' => 'setDateRattachementFacture',
        'created_at' => 'setCreatedAt',
        'updated_at' => 'setUpdatedAt'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'centre_id' => 'getCentreId',
        'facture_id' => 'getFactureId',
        'emetteur_type' => 'getEmetteurType',
        'emetteur_id' => 'getEmetteurId',
        'date' => 'getDate',
        'method' => 'getMethod',
        'reference' => 'getReference',
        'amount' => 'getAmount',
        'deposit' => 'getDeposit',
        'account_id' => 'getAccountId',
        'external_payment' => 'getExternalPayment',
        'num_dossier_cpf' => 'getNumDossierCpf',
        'date_rattachement_facture' => 'getDateRattachementFacture',
        'created_at' => 'getCreatedAt',
        'updated_at' => 'getUpdatedAt'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array<string, string>
     */
    public static function attributeMap(): array
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array<string, string>
     */
    public static function setters(): array
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array<string, string>
     */
    public static function getters(): array
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName(): string
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var array
     */
    protected array $container = [];

    /**
     * Constructor
     *
     * @param array $data Associated array of property values initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('id', $data ?? [], null);
        $this->setIfExists('centre_id', $data ?? [], null);
        $this->setIfExists('facture_id', $data ?? [], null);
        $this->setIfExists('emetteur_type', $data ?? [], null);
        $this->setIfExists('emetteur_id', $data ?? [], null);
        $this->setIfExists('date', $data ?? [], null);
        $this->setIfExists('method', $data ?? [], null);
        $this->setIfExists('reference', $data ?? [], null);
        $this->setIfExists('amount', $data ?? [], null);
        $this->setIfExists('deposit', $data ?? [], null);
        $this->setIfExists('account_id', $data ?? [], null);
        $this->setIfExists('external_payment', $data ?? [], null);
        $this->setIfExists('num_dossier_cpf', $data ?? [], null);
        $this->setIfExists('date_rattachement_facture', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('updated_at', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, mixed $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return string[] invalid properties with reasons
     */
    public function listInvalidProperties(): array
    {
        $invalidProperties = [];

        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
        }
        if ($this->container['created_at'] === null) {
            $invalidProperties[] = "'created_at' can't be null";
        }
        if ($this->container['updated_at'] === null) {
            $invalidProperties[] = "'updated_at' can't be null";
        }
        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid(): bool
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets id
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param int $id id
     *
     * @return $this
     */
    public function setId(int $id): static
    {
        if (is_null($id)) {
            throw new InvalidArgumentException('non-nullable id cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * Gets centre_id
     *
     * @return int|null
     */
    public function getCentreId(): ?int
    {
        return $this->container['centre_id'];
    }

    /**
     * Sets centre_id
     *
     * @param int|null $centre_id centre_id
     *
     * @return $this
     */
    public function setCentreId(?int $centre_id): static
    {
        if (is_null($centre_id)) {
            array_push($this->openAPINullablesSetToNull, 'centre_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('centre_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['centre_id'] = $centre_id;

        return $this;
    }

    /**
     * Gets facture_id
     *
     * @return int|null
     */
    public function getFactureId(): ?int
    {
        return $this->container['facture_id'];
    }

    /**
     * Sets facture_id
     *
     * @param int|null $facture_id facture_id
     *
     * @return $this
     */
    public function setFactureId(?int $facture_id): static
    {
        if (is_null($facture_id)) {
            array_push($this->openAPINullablesSetToNull, 'facture_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('facture_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['facture_id'] = $facture_id;

        return $this;
    }

    /**
     * Gets emetteur_type
     *
     * @return string|null
     */
    public function getEmetteurType(): ?string
    {
        return $this->container['emetteur_type'];
    }

    /**
     * Sets emetteur_type
     *
     * @param string|null $emetteur_type emetteur_type
     *
     * @return $this
     */
    public function setEmetteurType(?string $emetteur_type): static
    {
        if (is_null($emetteur_type)) {
            throw new InvalidArgumentException('non-nullable emetteur_type cannot be null');
        }
        $this->container['emetteur_type'] = $emetteur_type;

        return $this;
    }

    /**
     * Gets emetteur_id
     *
     * @return int|null
     */
    public function getEmetteurId(): ?int
    {
        return $this->container['emetteur_id'];
    }

    /**
     * Sets emetteur_id
     *
     * @param int|null $emetteur_id emetteur_id
     *
     * @return $this
     */
    public function setEmetteurId(?int $emetteur_id): static
    {
        if (is_null($emetteur_id)) {
            array_push($this->openAPINullablesSetToNull, 'emetteur_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('emetteur_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['emetteur_id'] = $emetteur_id;

        return $this;
    }

    /**
     * Gets date
     *
     * @return \DateTime|null
     */
    public function getDate(): ?\DateTime
    {
        return $this->container['date'];
    }

    /**
     * Sets date
     *
     * @param \DateTime|null $date date
     *
     * @return $this
     */
    public function setDate(?\DateTime $date): static
    {
        if (is_null($date)) {
            array_push($this->openAPINullablesSetToNull, 'date');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date'] = $date;

        return $this;
    }

    /**
     * Gets method
     *
     * @return string|null
     */
    public function getMethod(): ?string
    {
        return $this->container['method'];
    }

    /**
     * Sets method
     *
     * @param string|null $method Moyen de paiement du règlement. Valeurs possibles : `virement`, `cheque`, `prelevement`, `cb`, `paypal`, `especes`, `stripe`, `cheque_formation`, `cheque_ancv`, `carte_cadeau`, `paiement_plusieurs_fois`, `autre`, ou une chaîne vide quand il n'est pas renseigné.
     *
     * @return $this
     */
    public function setMethod(?string $method): static
    {
        if (is_null($method)) {
            array_push($this->openAPINullablesSetToNull, 'method');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('method', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['method'] = $method;

        return $this;
    }

    /**
     * Gets reference
     *
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->container['reference'];
    }

    /**
     * Sets reference
     *
     * @param string|null $reference reference
     *
     * @return $this
     */
    public function setReference(?string $reference): static
    {
        if (is_null($reference)) {
            throw new InvalidArgumentException('non-nullable reference cannot be null');
        }
        $this->container['reference'] = $reference;

        return $this;
    }

    /**
     * Gets amount
     *
     * @return float|null
     */
    public function getAmount(): ?float
    {
        return $this->container['amount'];
    }

    /**
     * Sets amount
     *
     * @param float|null $amount amount
     *
     * @return $this
     */
    public function setAmount(?float $amount): static
    {
        if (is_null($amount)) {
            array_push($this->openAPINullablesSetToNull, 'amount');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('amount', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['amount'] = $amount;

        return $this;
    }

    /**
     * Gets deposit
     *
     * @return float|null
     */
    public function getDeposit(): ?float
    {
        return $this->container['deposit'];
    }

    /**
     * Sets deposit
     *
     * @param float|null $deposit Pourcentage du montant facturé que représente le règlement quand c'est un acompte. `null`, `0` ou `100` pour un règlement qui n'est pas un acompte.
     *
     * @return $this
     */
    public function setDeposit(?float $deposit): static
    {
        if (is_null($deposit)) {
            array_push($this->openAPINullablesSetToNull, 'deposit');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('deposit', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['deposit'] = $deposit;

        return $this;
    }

    /**
     * Gets account_id
     *
     * @return int|null
     */
    public function getAccountId(): ?int
    {
        return $this->container['account_id'];
    }

    /**
     * Sets account_id
     *
     * @param int|null $account_id account_id
     *
     * @return $this
     */
    public function setAccountId(?int $account_id): static
    {
        if (is_null($account_id)) {
            array_push($this->openAPINullablesSetToNull, 'account_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('account_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['account_id'] = $account_id;

        return $this;
    }

    /**
     * Gets external_payment
     *
     * @return bool|null
     */
    public function getExternalPayment(): ?bool
    {
        return $this->container['external_payment'];
    }

    /**
     * Sets external_payment
     *
     * @param bool|null $external_payment external_payment
     *
     * @return $this
     */
    public function setExternalPayment(?bool $external_payment): static
    {
        if (is_null($external_payment)) {
            throw new InvalidArgumentException('non-nullable external_payment cannot be null');
        }
        $this->container['external_payment'] = $external_payment;

        return $this;
    }

    /**
     * Gets num_dossier_cpf
     *
     * @return string|null
     */
    public function getNumDossierCpf(): ?string
    {
        return $this->container['num_dossier_cpf'];
    }

    /**
     * Sets num_dossier_cpf
     *
     * @param string|null $num_dossier_cpf num_dossier_cpf
     *
     * @return $this
     */
    public function setNumDossierCpf(?string $num_dossier_cpf): static
    {
        if (is_null($num_dossier_cpf)) {
            throw new InvalidArgumentException('non-nullable num_dossier_cpf cannot be null');
        }
        $this->container['num_dossier_cpf'] = $num_dossier_cpf;

        return $this;
    }

    /**
     * Gets date_rattachement_facture
     *
     * @return string|null
     */
    public function getDateRattachementFacture(): ?string
    {
        return $this->container['date_rattachement_facture'];
    }

    /**
     * Sets date_rattachement_facture
     *
     * @param string|null $date_rattachement_facture date_rattachement_facture
     *
     * @return $this
     */
    public function setDateRattachementFacture(?string $date_rattachement_facture): static
    {
        if (is_null($date_rattachement_facture)) {
            throw new InvalidArgumentException('non-nullable date_rattachement_facture cannot be null');
        }
        $this->container['date_rattachement_facture'] = $date_rattachement_facture;

        return $this;
    }

    /**
     * Gets created_at
     *
     * @return \DateTime
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->container['created_at'];
    }

    /**
     * Sets created_at
     *
     * @param \DateTime $created_at Heure de Paris (Europe/Paris), heure d'été comprise.
     *
     * @return $this
     */
    public function setCreatedAt(?\DateTime $created_at): static
    {
        if (is_null($created_at)) {
            array_push($this->openAPINullablesSetToNull, 'created_at');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('created_at', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['created_at'] = $created_at;

        return $this;
    }

    /**
     * Gets updated_at
     *
     * @return \DateTime
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->container['updated_at'];
    }

    /**
     * Sets updated_at
     *
     * @param \DateTime $updated_at Heure de Paris (Europe/Paris), heure d'été comprise.
     *
     * @return $this
     */
    public function setUpdatedAt(?\DateTime $updated_at): static
    {
        if (is_null($updated_at)) {
            array_push($this->openAPINullablesSetToNull, 'updated_at');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('updated_at', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['updated_at'] = $updated_at;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param string $offset Offset
     *
     * @return mixed|null
     */
    #[ReturnTypeWillChange]
    public function offsetGet(mixed $offset): mixed
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param string|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[ReturnTypeWillChange]
    public function jsonSerialize(): mixed
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString(): string
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue(): string
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


