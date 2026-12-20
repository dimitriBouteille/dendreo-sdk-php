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
 * FactureDesc Class Doc Comment
 *
 * Generated from the Dendreo OpenAPI specification, do not edit manually.
 *
 * @package  Dbout\DendreoSdk
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class FactureDesc implements ModelInterface, ArrayAccess, JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static string $openAPIModelName = 'FactureDesc';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var array<string, string>
      */
    protected static array $openAPITypes = [
        'id' => 'int',
        'created_at' => '\DateTime',
        'updated_at' => '\DateTime',
        'id_facture' => 'int',
        'id_financement' => 'int',
        'id_lfp' => 'int',
        'id_lfb' => 'int',
        'id_action_de_formation' => 'int',
        'id_categorie_produit' => 'int',
        'id_lap' => 'int',
        'id_budget' => 'int',
        'intitule' => 'string',
        'mode_compta' => 'string',
        'compte' => 'string',
        'categorie_operation' => 'string',
        'intitule_formation' => 'string',
        'intitule_court_formation' => 'string',
        'id_add' => 'int',
        'id_edit' => 'int',
        'quantite' => 'float',
        'montant_unitaire_ht' => 'float',
        'montant_total_ht' => 'float',
        'tva' => 'float',
        'montant_total_ttc' => 'float'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var array<string, string|null>
      */
    protected static array $openAPIFormats = [
        'id' => null,
        'created_at' => 'date-time',
        'updated_at' => 'date-time',
        'id_facture' => null,
        'id_financement' => null,
        'id_lfp' => null,
        'id_lfb' => null,
        'id_action_de_formation' => null,
        'id_categorie_produit' => null,
        'id_lap' => null,
        'id_budget' => null,
        'intitule' => null,
        'mode_compta' => null,
        'compte' => null,
        'categorie_operation' => null,
        'intitule_formation' => null,
        'intitule_court_formation' => null,
        'id_add' => null,
        'id_edit' => null,
        'quantite' => null,
        'montant_unitaire_ht' => null,
        'montant_total_ht' => null,
        'tva' => null,
        'montant_total_ttc' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var array<string, bool>
      */
    protected static array $openAPINullables = [
        'id' => false,
        'created_at' => true,
        'updated_at' => true,
        'id_facture' => false,
        'id_financement' => true,
        'id_lfp' => true,
        'id_lfb' => true,
        'id_action_de_formation' => true,
        'id_categorie_produit' => false,
        'id_lap' => true,
        'id_budget' => true,
        'intitule' => true,
        'mode_compta' => true,
        'compte' => true,
        'categorie_operation' => true,
        'intitule_formation' => true,
        'intitule_court_formation' => true,
        'id_add' => true,
        'id_edit' => true,
        'quantite' => true,
        'montant_unitaire_ht' => true,
        'montant_total_ht' => true,
        'tva' => true,
        'montant_total_ttc' => true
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
        'created_at' => 'created_at',
        'updated_at' => 'updated_at',
        'id_facture' => 'id_facture',
        'id_financement' => 'id_financement',
        'id_lfp' => 'id_lfp',
        'id_lfb' => 'id_lfb',
        'id_action_de_formation' => 'id_action_de_formation',
        'id_categorie_produit' => 'id_categorie_produit',
        'id_lap' => 'id_lap',
        'id_budget' => 'id_budget',
        'intitule' => 'intitule',
        'mode_compta' => 'mode_compta',
        'compte' => 'compte',
        'categorie_operation' => 'categorie_operation',
        'intitule_formation' => 'intitule_formation',
        'intitule_court_formation' => 'intitule_court_formation',
        'id_add' => 'id_add',
        'id_edit' => 'id_edit',
        'quantite' => 'quantite',
        'montant_unitaire_ht' => 'montant_unitaire_ht',
        'montant_total_ht' => 'montant_total_ht',
        'tva' => 'tva',
        'montant_total_ttc' => 'montant_total_ttc'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'created_at' => 'setCreatedAt',
        'updated_at' => 'setUpdatedAt',
        'id_facture' => 'setIdFacture',
        'id_financement' => 'setIdFinancement',
        'id_lfp' => 'setIdLfp',
        'id_lfb' => 'setIdLfb',
        'id_action_de_formation' => 'setIdActionDeFormation',
        'id_categorie_produit' => 'setIdCategorieProduit',
        'id_lap' => 'setIdLap',
        'id_budget' => 'setIdBudget',
        'intitule' => 'setIntitule',
        'mode_compta' => 'setModeCompta',
        'compte' => 'setCompte',
        'categorie_operation' => 'setCategorieOperation',
        'intitule_formation' => 'setIntituleFormation',
        'intitule_court_formation' => 'setIntituleCourtFormation',
        'id_add' => 'setIdAdd',
        'id_edit' => 'setIdEdit',
        'quantite' => 'setQuantite',
        'montant_unitaire_ht' => 'setMontantUnitaireHt',
        'montant_total_ht' => 'setMontantTotalHt',
        'tva' => 'setTva',
        'montant_total_ttc' => 'setMontantTotalTtc'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'created_at' => 'getCreatedAt',
        'updated_at' => 'getUpdatedAt',
        'id_facture' => 'getIdFacture',
        'id_financement' => 'getIdFinancement',
        'id_lfp' => 'getIdLfp',
        'id_lfb' => 'getIdLfb',
        'id_action_de_formation' => 'getIdActionDeFormation',
        'id_categorie_produit' => 'getIdCategorieProduit',
        'id_lap' => 'getIdLap',
        'id_budget' => 'getIdBudget',
        'intitule' => 'getIntitule',
        'mode_compta' => 'getModeCompta',
        'compte' => 'getCompte',
        'categorie_operation' => 'getCategorieOperation',
        'intitule_formation' => 'getIntituleFormation',
        'intitule_court_formation' => 'getIntituleCourtFormation',
        'id_add' => 'getIdAdd',
        'id_edit' => 'getIdEdit',
        'quantite' => 'getQuantite',
        'montant_unitaire_ht' => 'getMontantUnitaireHt',
        'montant_total_ht' => 'getMontantTotalHt',
        'tva' => 'getTva',
        'montant_total_ttc' => 'getMontantTotalTtc'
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
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('updated_at', $data ?? [], null);
        $this->setIfExists('id_facture', $data ?? [], null);
        $this->setIfExists('id_financement', $data ?? [], null);
        $this->setIfExists('id_lfp', $data ?? [], null);
        $this->setIfExists('id_lfb', $data ?? [], null);
        $this->setIfExists('id_action_de_formation', $data ?? [], null);
        $this->setIfExists('id_categorie_produit', $data ?? [], null);
        $this->setIfExists('id_lap', $data ?? [], null);
        $this->setIfExists('id_budget', $data ?? [], null);
        $this->setIfExists('intitule', $data ?? [], null);
        $this->setIfExists('mode_compta', $data ?? [], null);
        $this->setIfExists('compte', $data ?? [], null);
        $this->setIfExists('categorie_operation', $data ?? [], null);
        $this->setIfExists('intitule_formation', $data ?? [], null);
        $this->setIfExists('intitule_court_formation', $data ?? [], null);
        $this->setIfExists('id_add', $data ?? [], null);
        $this->setIfExists('id_edit', $data ?? [], null);
        $this->setIfExists('quantite', $data ?? [], null);
        $this->setIfExists('montant_unitaire_ht', $data ?? [], null);
        $this->setIfExists('montant_total_ht', $data ?? [], null);
        $this->setIfExists('tva', $data ?? [], null);
        $this->setIfExists('montant_total_ttc', $data ?? [], null);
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
     * Gets id_facture
     *
     * @return int|null
     */
    public function getIdFacture(): ?int
    {
        return $this->container['id_facture'];
    }

    /**
     * Sets id_facture
     *
     * @param int|null $id_facture id_facture
     *
     * @return $this
     */
    public function setIdFacture(?int $id_facture): static
    {
        if (is_null($id_facture)) {
            throw new InvalidArgumentException('non-nullable id_facture cannot be null');
        }
        $this->container['id_facture'] = $id_facture;

        return $this;
    }

    /**
     * Gets id_financement
     *
     * @return int|null
     */
    public function getIdFinancement(): ?int
    {
        return $this->container['id_financement'];
    }

    /**
     * Sets id_financement
     *
     * @param int|null $id_financement id_financement
     *
     * @return $this
     */
    public function setIdFinancement(?int $id_financement): static
    {
        if (is_null($id_financement)) {
            array_push($this->openAPINullablesSetToNull, 'id_financement');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_financement', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_financement'] = $id_financement;

        return $this;
    }

    /**
     * Gets id_lfp
     *
     * @return int|null
     */
    public function getIdLfp(): ?int
    {
        return $this->container['id_lfp'];
    }

    /**
     * Sets id_lfp
     *
     * @param int|null $id_lfp id_lfp
     *
     * @return $this
     */
    public function setIdLfp(?int $id_lfp): static
    {
        if (is_null($id_lfp)) {
            array_push($this->openAPINullablesSetToNull, 'id_lfp');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_lfp', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_lfp'] = $id_lfp;

        return $this;
    }

    /**
     * Gets id_lfb
     *
     * @return int|null
     */
    public function getIdLfb(): ?int
    {
        return $this->container['id_lfb'];
    }

    /**
     * Sets id_lfb
     *
     * @param int|null $id_lfb id_lfb
     *
     * @return $this
     */
    public function setIdLfb(?int $id_lfb): static
    {
        if (is_null($id_lfb)) {
            array_push($this->openAPINullablesSetToNull, 'id_lfb');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_lfb', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_lfb'] = $id_lfb;

        return $this;
    }

    /**
     * Gets id_action_de_formation
     *
     * @return int|null
     */
    public function getIdActionDeFormation(): ?int
    {
        return $this->container['id_action_de_formation'];
    }

    /**
     * Sets id_action_de_formation
     *
     * @param int|null $id_action_de_formation `null` pour une ligne hors formation.
     *
     * @return $this
     */
    public function setIdActionDeFormation(?int $id_action_de_formation): static
    {
        if (is_null($id_action_de_formation)) {
            array_push($this->openAPINullablesSetToNull, 'id_action_de_formation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_action_de_formation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_action_de_formation'] = $id_action_de_formation;

        return $this;
    }

    /**
     * Gets id_categorie_produit
     *
     * @return int|null
     */
    public function getIdCategorieProduit(): ?int
    {
        return $this->container['id_categorie_produit'];
    }

    /**
     * Sets id_categorie_produit
     *
     * @param int|null $id_categorie_produit id_categorie_produit
     *
     * @return $this
     */
    public function setIdCategorieProduit(?int $id_categorie_produit): static
    {
        if (is_null($id_categorie_produit)) {
            throw new InvalidArgumentException('non-nullable id_categorie_produit cannot be null');
        }
        $this->container['id_categorie_produit'] = $id_categorie_produit;

        return $this;
    }

    /**
     * Gets id_lap
     *
     * @return int|null
     */
    public function getIdLap(): ?int
    {
        return $this->container['id_lap'];
    }

    /**
     * Sets id_lap
     *
     * @param int|null $id_lap id_lap
     *
     * @return $this
     */
    public function setIdLap(?int $id_lap): static
    {
        if (is_null($id_lap)) {
            array_push($this->openAPINullablesSetToNull, 'id_lap');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_lap', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_lap'] = $id_lap;

        return $this;
    }

    /**
     * Gets id_budget
     *
     * @return int|null
     */
    public function getIdBudget(): ?int
    {
        return $this->container['id_budget'];
    }

    /**
     * Sets id_budget
     *
     * @param int|null $id_budget id_budget
     *
     * @return $this
     */
    public function setIdBudget(?int $id_budget): static
    {
        if (is_null($id_budget)) {
            array_push($this->openAPINullablesSetToNull, 'id_budget');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_budget', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_budget'] = $id_budget;

        return $this;
    }

    /**
     * Gets intitule
     *
     * @return string|null
     */
    public function getIntitule(): ?string
    {
        return $this->container['intitule'];
    }

    /**
     * Sets intitule
     *
     * @param string|null $intitule intitule
     *
     * @return $this
     */
    public function setIntitule(?string $intitule): static
    {
        if (is_null($intitule)) {
            array_push($this->openAPINullablesSetToNull, 'intitule');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('intitule', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['intitule'] = $intitule;

        return $this;
    }

    /**
     * Gets mode_compta
     *
     * @return string|null
     */
    public function getModeCompta(): ?string
    {
        return $this->container['mode_compta'];
    }

    /**
     * Sets mode_compta
     *
     * @param string|null $mode_compta mode_compta
     *
     * @return $this
     */
    public function setModeCompta(?string $mode_compta): static
    {
        if (is_null($mode_compta)) {
            array_push($this->openAPINullablesSetToNull, 'mode_compta');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('mode_compta', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['mode_compta'] = $mode_compta;

        return $this;
    }

    /**
     * Gets compte
     *
     * @return string|null
     */
    public function getCompte(): ?string
    {
        return $this->container['compte'];
    }

    /**
     * Sets compte
     *
     * @param string|null $compte compte
     *
     * @return $this
     */
    public function setCompte(?string $compte): static
    {
        if (is_null($compte)) {
            array_push($this->openAPINullablesSetToNull, 'compte');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('compte', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['compte'] = $compte;

        return $this;
    }

    /**
     * Gets categorie_operation
     *
     * @return string|null
     */
    public function getCategorieOperation(): ?string
    {
        return $this->container['categorie_operation'];
    }

    /**
     * Sets categorie_operation
     *
     * @param string|null $categorie_operation categorie_operation
     *
     * @return $this
     */
    public function setCategorieOperation(?string $categorie_operation): static
    {
        if (is_null($categorie_operation)) {
            array_push($this->openAPINullablesSetToNull, 'categorie_operation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('categorie_operation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['categorie_operation'] = $categorie_operation;

        return $this;
    }

    /**
     * Gets intitule_formation
     *
     * @return string|null
     */
    public function getIntituleFormation(): ?string
    {
        return $this->container['intitule_formation'];
    }

    /**
     * Sets intitule_formation
     *
     * @param string|null $intitule_formation intitule_formation
     *
     * @return $this
     */
    public function setIntituleFormation(?string $intitule_formation): static
    {
        if (is_null($intitule_formation)) {
            array_push($this->openAPINullablesSetToNull, 'intitule_formation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('intitule_formation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['intitule_formation'] = $intitule_formation;

        return $this;
    }

    /**
     * Gets intitule_court_formation
     *
     * @return string|null
     */
    public function getIntituleCourtFormation(): ?string
    {
        return $this->container['intitule_court_formation'];
    }

    /**
     * Sets intitule_court_formation
     *
     * @param string|null $intitule_court_formation intitule_court_formation
     *
     * @return $this
     */
    public function setIntituleCourtFormation(?string $intitule_court_formation): static
    {
        if (is_null($intitule_court_formation)) {
            array_push($this->openAPINullablesSetToNull, 'intitule_court_formation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('intitule_court_formation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['intitule_court_formation'] = $intitule_court_formation;

        return $this;
    }

    /**
     * Gets id_add
     *
     * @return int|null
     */
    public function getIdAdd(): ?int
    {
        return $this->container['id_add'];
    }

    /**
     * Sets id_add
     *
     * @param int|null $id_add id_add
     *
     * @return $this
     */
    public function setIdAdd(?int $id_add): static
    {
        if (is_null($id_add)) {
            array_push($this->openAPINullablesSetToNull, 'id_add');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_add', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_add'] = $id_add;

        return $this;
    }

    /**
     * Gets id_edit
     *
     * @return int|null
     */
    public function getIdEdit(): ?int
    {
        return $this->container['id_edit'];
    }

    /**
     * Sets id_edit
     *
     * @param int|null $id_edit id_edit
     *
     * @return $this
     */
    public function setIdEdit(?int $id_edit): static
    {
        if (is_null($id_edit)) {
            array_push($this->openAPINullablesSetToNull, 'id_edit');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_edit', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_edit'] = $id_edit;

        return $this;
    }

    /**
     * Gets quantite
     *
     * @return float|null
     */
    public function getQuantite(): ?float
    {
        return $this->container['quantite'];
    }

    /**
     * Sets quantite
     *
     * @param float|null $quantite Quantité facturée, avec 4 décimales.
     *
     * @return $this
     */
    public function setQuantite(?float $quantite): static
    {
        if (is_null($quantite)) {
            array_push($this->openAPINullablesSetToNull, 'quantite');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('quantite', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['quantite'] = $quantite;

        return $this;
    }

    /**
     * Gets montant_unitaire_ht
     *
     * @return float|null
     */
    public function getMontantUnitaireHt(): ?float
    {
        return $this->container['montant_unitaire_ht'];
    }

    /**
     * Sets montant_unitaire_ht
     *
     * @param float|null $montant_unitaire_ht Prix unitaire HT, avec 4 décimales.
     *
     * @return $this
     */
    public function setMontantUnitaireHt(?float $montant_unitaire_ht): static
    {
        if (is_null($montant_unitaire_ht)) {
            array_push($this->openAPINullablesSetToNull, 'montant_unitaire_ht');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('montant_unitaire_ht', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['montant_unitaire_ht'] = $montant_unitaire_ht;

        return $this;
    }

    /**
     * Gets montant_total_ht
     *
     * @return float|null
     */
    public function getMontantTotalHt(): ?float
    {
        return $this->container['montant_total_ht'];
    }

    /**
     * Sets montant_total_ht
     *
     * @param float|null $montant_total_ht montant_total_ht
     *
     * @return $this
     */
    public function setMontantTotalHt(?float $montant_total_ht): static
    {
        if (is_null($montant_total_ht)) {
            array_push($this->openAPINullablesSetToNull, 'montant_total_ht');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('montant_total_ht', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['montant_total_ht'] = $montant_total_ht;

        return $this;
    }

    /**
     * Gets tva
     *
     * @return float|null
     */
    public function getTva(): ?float
    {
        return $this->container['tva'];
    }

    /**
     * Sets tva
     *
     * @param float|null $tva tva
     *
     * @return $this
     */
    public function setTva(?float $tva): static
    {
        if (is_null($tva)) {
            array_push($this->openAPINullablesSetToNull, 'tva');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('tva', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['tva'] = $tva;

        return $this;
    }

    /**
     * Gets montant_total_ttc
     *
     * @return float|null
     */
    public function getMontantTotalTtc(): ?float
    {
        return $this->container['montant_total_ttc'];
    }

    /**
     * Sets montant_total_ttc
     *
     * @param float|null $montant_total_ttc montant_total_ttc
     *
     * @return $this
     */
    public function setMontantTotalTtc(?float $montant_total_ttc): static
    {
        if (is_null($montant_total_ttc)) {
            array_push($this->openAPINullablesSetToNull, 'montant_total_ttc');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('montant_total_ttc', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['montant_total_ttc'] = $montant_total_ttc;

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


