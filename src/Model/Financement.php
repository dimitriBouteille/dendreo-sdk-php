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
 * Financement Class Doc Comment
 *
 * Generated from the Dendreo OpenAPI specification, do not edit manually.
 *
 * @package  Dbout\DendreoSdk
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class Financement implements ModelInterface, ArrayAccess, JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static string $openAPIModelName = 'Financement';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var array<string, string>
      */
    protected static array $openAPITypes = [
        'id' => 'int',
        'id_action_de_formation' => 'int',
        'type' => 'string',
        'categorie' => 'string',
        'id_finance' => 'int',
        'id_financeur' => 'int',
        'id_categorie_produit' => 'int',
        'numero_dossier' => 'string',
        'regle_facturation' => 'string',
        'montant_finance' => 'float',
        'montant_finance_hors_formation' => 'float',
        'montant_refacture' => 'float',
        'montant_total_finance' => 'float',
        'montant_total_facture' => 'float',
        'montant_total_paye' => 'float',
        'created_at' => '\DateTime',
        'id_add' => 'int',
        'updated_at' => '\DateTime',
        'id_edit' => 'int',
        'deleted_at' => '\DateTime',
        'id_delete' => 'int'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var array<string, string|null>
      */
    protected static array $openAPIFormats = [
        'id' => null,
        'id_action_de_formation' => null,
        'type' => null,
        'categorie' => null,
        'id_finance' => null,
        'id_financeur' => null,
        'id_categorie_produit' => null,
        'numero_dossier' => null,
        'regle_facturation' => null,
        'montant_finance' => null,
        'montant_finance_hors_formation' => null,
        'montant_refacture' => null,
        'montant_total_finance' => null,
        'montant_total_facture' => null,
        'montant_total_paye' => null,
        'created_at' => 'date-time',
        'id_add' => null,
        'updated_at' => 'date-time',
        'id_edit' => null,
        'deleted_at' => 'date-time',
        'id_delete' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var array<string, bool>
      */
    protected static array $openAPINullables = [
        'id' => false,
        'id_action_de_formation' => false,
        'type' => false,
        'categorie' => false,
        'id_finance' => false,
        'id_financeur' => false,
        'id_categorie_produit' => false,
        'numero_dossier' => false,
        'regle_facturation' => false,
        'montant_finance' => false,
        'montant_finance_hors_formation' => false,
        'montant_refacture' => false,
        'montant_total_finance' => false,
        'montant_total_facture' => false,
        'montant_total_paye' => false,
        'created_at' => true,
        'id_add' => true,
        'updated_at' => true,
        'id_edit' => true,
        'deleted_at' => true,
        'id_delete' => true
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
        'id_action_de_formation' => 'id_action_de_formation',
        'type' => 'type',
        'categorie' => 'categorie',
        'id_finance' => 'id_finance',
        'id_financeur' => 'id_financeur',
        'id_categorie_produit' => 'id_categorie_produit',
        'numero_dossier' => 'numero_dossier',
        'regle_facturation' => 'regle_facturation',
        'montant_finance' => 'montant_finance',
        'montant_finance_hors_formation' => 'montant_finance_hors_formation',
        'montant_refacture' => 'montant_refacture',
        'montant_total_finance' => 'montant_total_finance',
        'montant_total_facture' => 'montant_total_facture',
        'montant_total_paye' => 'montant_total_paye',
        'created_at' => 'created_at',
        'id_add' => 'id_add',
        'updated_at' => 'updated_at',
        'id_edit' => 'id_edit',
        'deleted_at' => 'deleted_at',
        'id_delete' => 'id_delete'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'id_action_de_formation' => 'setIdActionDeFormation',
        'type' => 'setType',
        'categorie' => 'setCategorie',
        'id_finance' => 'setIdFinance',
        'id_financeur' => 'setIdFinanceur',
        'id_categorie_produit' => 'setIdCategorieProduit',
        'numero_dossier' => 'setNumeroDossier',
        'regle_facturation' => 'setRegleFacturation',
        'montant_finance' => 'setMontantFinance',
        'montant_finance_hors_formation' => 'setMontantFinanceHorsFormation',
        'montant_refacture' => 'setMontantRefacture',
        'montant_total_finance' => 'setMontantTotalFinance',
        'montant_total_facture' => 'setMontantTotalFacture',
        'montant_total_paye' => 'setMontantTotalPaye',
        'created_at' => 'setCreatedAt',
        'id_add' => 'setIdAdd',
        'updated_at' => 'setUpdatedAt',
        'id_edit' => 'setIdEdit',
        'deleted_at' => 'setDeletedAt',
        'id_delete' => 'setIdDelete'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'id_action_de_formation' => 'getIdActionDeFormation',
        'type' => 'getType',
        'categorie' => 'getCategorie',
        'id_finance' => 'getIdFinance',
        'id_financeur' => 'getIdFinanceur',
        'id_categorie_produit' => 'getIdCategorieProduit',
        'numero_dossier' => 'getNumeroDossier',
        'regle_facturation' => 'getRegleFacturation',
        'montant_finance' => 'getMontantFinance',
        'montant_finance_hors_formation' => 'getMontantFinanceHorsFormation',
        'montant_refacture' => 'getMontantRefacture',
        'montant_total_finance' => 'getMontantTotalFinance',
        'montant_total_facture' => 'getMontantTotalFacture',
        'montant_total_paye' => 'getMontantTotalPaye',
        'created_at' => 'getCreatedAt',
        'id_add' => 'getIdAdd',
        'updated_at' => 'getUpdatedAt',
        'id_edit' => 'getIdEdit',
        'deleted_at' => 'getDeletedAt',
        'id_delete' => 'getIdDelete'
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
        $this->setIfExists('id_action_de_formation', $data ?? [], null);
        $this->setIfExists('type', $data ?? [], null);
        $this->setIfExists('categorie', $data ?? [], null);
        $this->setIfExists('id_finance', $data ?? [], null);
        $this->setIfExists('id_financeur', $data ?? [], null);
        $this->setIfExists('id_categorie_produit', $data ?? [], null);
        $this->setIfExists('numero_dossier', $data ?? [], null);
        $this->setIfExists('regle_facturation', $data ?? [], null);
        $this->setIfExists('montant_finance', $data ?? [], null);
        $this->setIfExists('montant_finance_hors_formation', $data ?? [], null);
        $this->setIfExists('montant_refacture', $data ?? [], null);
        $this->setIfExists('montant_total_finance', $data ?? [], null);
        $this->setIfExists('montant_total_facture', $data ?? [], null);
        $this->setIfExists('montant_total_paye', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('id_add', $data ?? [], null);
        $this->setIfExists('updated_at', $data ?? [], null);
        $this->setIfExists('id_edit', $data ?? [], null);
        $this->setIfExists('deleted_at', $data ?? [], null);
        $this->setIfExists('id_delete', $data ?? [], null);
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
        if ($this->container['deleted_at'] === null) {
            $invalidProperties[] = "'deleted_at' can't be null";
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
     * @param int|null $id_action_de_formation id_action_de_formation
     *
     * @return $this
     */
    public function setIdActionDeFormation(?int $id_action_de_formation): static
    {
        if (is_null($id_action_de_formation)) {
            throw new InvalidArgumentException('non-nullable id_action_de_formation cannot be null');
        }
        $this->container['id_action_de_formation'] = $id_action_de_formation;

        return $this;
    }

    /**
     * Gets type
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->container['type'];
    }

    /**
     * Sets type
     *
     * @param string|null $type type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        if (is_null($type)) {
            throw new InvalidArgumentException('non-nullable type cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * Gets categorie
     *
     * @return string|null
     */
    public function getCategorie(): ?string
    {
        return $this->container['categorie'];
    }

    /**
     * Sets categorie
     *
     * @param string|null $categorie categorie
     *
     * @return $this
     */
    public function setCategorie(?string $categorie): static
    {
        if (is_null($categorie)) {
            throw new InvalidArgumentException('non-nullable categorie cannot be null');
        }
        $this->container['categorie'] = $categorie;

        return $this;
    }

    /**
     * Gets id_finance
     *
     * @return int|null
     */
    public function getIdFinance(): ?int
    {
        return $this->container['id_finance'];
    }

    /**
     * Sets id_finance
     *
     * @param int|null $id_finance Identifiant de l'entreprise financée.
     *
     * @return $this
     */
    public function setIdFinance(?int $id_finance): static
    {
        if (is_null($id_finance)) {
            throw new InvalidArgumentException('non-nullable id_finance cannot be null');
        }
        $this->container['id_finance'] = $id_finance;

        return $this;
    }

    /**
     * Gets id_financeur
     *
     * @return int|null
     */
    public function getIdFinanceur(): ?int
    {
        return $this->container['id_financeur'];
    }

    /**
     * Sets id_financeur
     *
     * @param int|null $id_financeur id_financeur
     *
     * @return $this
     */
    public function setIdFinanceur(?int $id_financeur): static
    {
        if (is_null($id_financeur)) {
            throw new InvalidArgumentException('non-nullable id_financeur cannot be null');
        }
        $this->container['id_financeur'] = $id_financeur;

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
     * Gets numero_dossier
     *
     * @return string|null
     */
    public function getNumeroDossier(): ?string
    {
        return $this->container['numero_dossier'];
    }

    /**
     * Sets numero_dossier
     *
     * @param string|null $numero_dossier numero_dossier
     *
     * @return $this
     */
    public function setNumeroDossier(?string $numero_dossier): static
    {
        if (is_null($numero_dossier)) {
            throw new InvalidArgumentException('non-nullable numero_dossier cannot be null');
        }
        $this->container['numero_dossier'] = $numero_dossier;

        return $this;
    }

    /**
     * Gets regle_facturation
     *
     * @return string|null
     */
    public function getRegleFacturation(): ?string
    {
        return $this->container['regle_facturation'];
    }

    /**
     * Sets regle_facturation
     *
     * @param string|null $regle_facturation regle_facturation
     *
     * @return $this
     */
    public function setRegleFacturation(?string $regle_facturation): static
    {
        if (is_null($regle_facturation)) {
            throw new InvalidArgumentException('non-nullable regle_facturation cannot be null');
        }
        $this->container['regle_facturation'] = $regle_facturation;

        return $this;
    }

    /**
     * Gets montant_finance
     *
     * @return float|null
     */
    public function getMontantFinance(): ?float
    {
        return $this->container['montant_finance'];
    }

    /**
     * Sets montant_finance
     *
     * @param float|null $montant_finance montant_finance
     *
     * @return $this
     */
    public function setMontantFinance(?float $montant_finance): static
    {
        if (is_null($montant_finance)) {
            throw new InvalidArgumentException('non-nullable montant_finance cannot be null');
        }
        $this->container['montant_finance'] = $montant_finance;

        return $this;
    }

    /**
     * Gets montant_finance_hors_formation
     *
     * @return float|null
     */
    public function getMontantFinanceHorsFormation(): ?float
    {
        return $this->container['montant_finance_hors_formation'];
    }

    /**
     * Sets montant_finance_hors_formation
     *
     * @param float|null $montant_finance_hors_formation montant_finance_hors_formation
     *
     * @return $this
     */
    public function setMontantFinanceHorsFormation(?float $montant_finance_hors_formation): static
    {
        if (is_null($montant_finance_hors_formation)) {
            throw new InvalidArgumentException('non-nullable montant_finance_hors_formation cannot be null');
        }
        $this->container['montant_finance_hors_formation'] = $montant_finance_hors_formation;

        return $this;
    }

    /**
     * Gets montant_refacture
     *
     * @return float|null
     */
    public function getMontantRefacture(): ?float
    {
        return $this->container['montant_refacture'];
    }

    /**
     * Sets montant_refacture
     *
     * @param float|null $montant_refacture montant_refacture
     *
     * @return $this
     */
    public function setMontantRefacture(?float $montant_refacture): static
    {
        if (is_null($montant_refacture)) {
            throw new InvalidArgumentException('non-nullable montant_refacture cannot be null');
        }
        $this->container['montant_refacture'] = $montant_refacture;

        return $this;
    }

    /**
     * Gets montant_total_finance
     *
     * @return float|null
     */
    public function getMontantTotalFinance(): ?float
    {
        return $this->container['montant_total_finance'];
    }

    /**
     * Sets montant_total_finance
     *
     * @param float|null $montant_total_finance Total du financement : montant financé, hors formation et refacturé.
     *
     * @return $this
     */
    public function setMontantTotalFinance(?float $montant_total_finance): static
    {
        if (is_null($montant_total_finance)) {
            throw new InvalidArgumentException('non-nullable montant_total_finance cannot be null');
        }
        $this->container['montant_total_finance'] = $montant_total_finance;

        return $this;
    }

    /**
     * Gets montant_total_facture
     *
     * @return float|null
     */
    public function getMontantTotalFacture(): ?float
    {
        return $this->container['montant_total_facture'];
    }

    /**
     * Sets montant_total_facture
     *
     * @param float|null $montant_total_facture Total facturé HT au titre du financement, sur toutes ses factures et pas seulement celle qui est retournée.
     *
     * @return $this
     */
    public function setMontantTotalFacture(?float $montant_total_facture): static
    {
        if (is_null($montant_total_facture)) {
            throw new InvalidArgumentException('non-nullable montant_total_facture cannot be null');
        }
        $this->container['montant_total_facture'] = $montant_total_facture;

        return $this;
    }

    /**
     * Gets montant_total_paye
     *
     * @return float|null
     */
    public function getMontantTotalPaye(): ?float
    {
        return $this->container['montant_total_paye'];
    }

    /**
     * Sets montant_total_paye
     *
     * @param float|null $montant_total_paye Total payé HT au titre du financement, sur toutes ses factures et pas seulement celle qui est retournée.
     *
     * @return $this
     */
    public function setMontantTotalPaye(?float $montant_total_paye): static
    {
        if (is_null($montant_total_paye)) {
            throw new InvalidArgumentException('non-nullable montant_total_paye cannot be null');
        }
        $this->container['montant_total_paye'] = $montant_total_paye;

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
     * Gets deleted_at
     *
     * @return \DateTime
     */
    public function getDeletedAt(): ?\DateTime
    {
        return $this->container['deleted_at'];
    }

    /**
     * Sets deleted_at
     *
     * @param \DateTime $deleted_at Heure de Paris (Europe/Paris), heure d'été comprise.
     *
     * @return $this
     */
    public function setDeletedAt(?\DateTime $deleted_at): static
    {
        if (is_null($deleted_at)) {
            array_push($this->openAPINullablesSetToNull, 'deleted_at');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('deleted_at', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['deleted_at'] = $deleted_at;

        return $this;
    }

    /**
     * Gets id_delete
     *
     * @return int|null
     */
    public function getIdDelete(): ?int
    {
        return $this->container['id_delete'];
    }

    /**
     * Sets id_delete
     *
     * @param int|null $id_delete id_delete
     *
     * @return $this
     */
    public function setIdDelete(?int $id_delete): static
    {
        if (is_null($id_delete)) {
            array_push($this->openAPINullablesSetToNull, 'id_delete');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_delete', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_delete'] = $id_delete;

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


