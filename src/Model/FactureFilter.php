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
 * FactureFilter Class Doc Comment
 *
 * Generated from the Dendreo OpenAPI specification, do not edit manually.
 *
 * @package  Dbout\DendreoSdk
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class FactureFilter implements ModelInterface, ArrayAccess, JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static string $openAPIModelName = 'FactureFilter';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var array<string, string>
      */
    protected static array $openAPITypes = [
        'id' => 'int[]',
        'numero_complet' => 'string[]',
        'id_entreprise' => 'int[]',
        'participant_id' => 'int[]',
        'id_opca' => 'int[]',
        'id_parent' => 'int[]',
        'statut_facturation' => 'string[]',
        'id_action_de_formation' => 'int[]',
        'id_centre_de_formation' => 'int[]',
        'type' => 'string',
        'echue_non_reglee' => 'bool',
        'date_emission' => 'string[]',
        'date_paiement' => 'string[]',
        'date_echeance' => 'string[]',
        'trashed' => 'string',
        'created_at' => 'string[]',
        'updated_at' => 'string[]'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var array<string, string|null>
      */
    protected static array $openAPIFormats = [
        'id' => null,
        'numero_complet' => null,
        'id_entreprise' => null,
        'participant_id' => null,
        'id_opca' => null,
        'id_parent' => null,
        'statut_facturation' => null,
        'id_action_de_formation' => null,
        'id_centre_de_formation' => null,
        'type' => null,
        'echue_non_reglee' => null,
        'date_emission' => null,
        'date_paiement' => null,
        'date_echeance' => null,
        'trashed' => null,
        'created_at' => null,
        'updated_at' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var array<string, bool>
      */
    protected static array $openAPINullables = [
        'id' => false,
        'numero_complet' => false,
        'id_entreprise' => false,
        'participant_id' => false,
        'id_opca' => false,
        'id_parent' => false,
        'statut_facturation' => false,
        'id_action_de_formation' => false,
        'id_centre_de_formation' => false,
        'type' => false,
        'echue_non_reglee' => false,
        'date_emission' => false,
        'date_paiement' => false,
        'date_echeance' => false,
        'trashed' => false,
        'created_at' => false,
        'updated_at' => false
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
        'numero_complet' => 'numero_complet',
        'id_entreprise' => 'id_entreprise',
        'participant_id' => 'participant_id',
        'id_opca' => 'id_opca',
        'id_parent' => 'id_parent',
        'statut_facturation' => 'statut_facturation',
        'id_action_de_formation' => 'id_action_de_formation',
        'id_centre_de_formation' => 'id_centre_de_formation',
        'type' => 'type',
        'echue_non_reglee' => 'echue_non_reglee',
        'date_emission' => 'date_emission',
        'date_paiement' => 'date_paiement',
        'date_echeance' => 'date_echeance',
        'trashed' => 'trashed',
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
        'numero_complet' => 'setNumeroComplet',
        'id_entreprise' => 'setIdEntreprise',
        'participant_id' => 'setParticipantId',
        'id_opca' => 'setIdOpca',
        'id_parent' => 'setIdParent',
        'statut_facturation' => 'setStatutFacturation',
        'id_action_de_formation' => 'setIdActionDeFormation',
        'id_centre_de_formation' => 'setIdCentreDeFormation',
        'type' => 'setType',
        'echue_non_reglee' => 'setEchueNonReglee',
        'date_emission' => 'setDateEmission',
        'date_paiement' => 'setDatePaiement',
        'date_echeance' => 'setDateEcheance',
        'trashed' => 'setTrashed',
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
        'numero_complet' => 'getNumeroComplet',
        'id_entreprise' => 'getIdEntreprise',
        'participant_id' => 'getParticipantId',
        'id_opca' => 'getIdOpca',
        'id_parent' => 'getIdParent',
        'statut_facturation' => 'getStatutFacturation',
        'id_action_de_formation' => 'getIdActionDeFormation',
        'id_centre_de_formation' => 'getIdCentreDeFormation',
        'type' => 'getType',
        'echue_non_reglee' => 'getEchueNonReglee',
        'date_emission' => 'getDateEmission',
        'date_paiement' => 'getDatePaiement',
        'date_echeance' => 'getDateEcheance',
        'trashed' => 'getTrashed',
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

    public const STATUT_FACTURATION_DRAFT = 'draft';
    public const STATUT_FACTURATION_PENDING = 'pending';
    public const STATUT_FACTURATION_VALIDATED = 'validated';
    public const TYPE_FACTURE = 'facture';
    public const TYPE_AVOIR = 'avoir';
    public const TRASHED_WITH = 'with';
    public const TRASHED_ONLY = 'only';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getStatutFacturationAllowableValues()
    {
        return [
            self::STATUT_FACTURATION_DRAFT,
            self::STATUT_FACTURATION_PENDING,
            self::STATUT_FACTURATION_VALIDATED,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getTypeAllowableValues()
    {
        return [
            self::TYPE_FACTURE,
            self::TYPE_AVOIR,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getTrashedAllowableValues()
    {
        return [
            self::TRASHED_WITH,
            self::TRASHED_ONLY,
        ];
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
        $this->setIfExists('numero_complet', $data ?? [], null);
        $this->setIfExists('id_entreprise', $data ?? [], null);
        $this->setIfExists('participant_id', $data ?? [], null);
        $this->setIfExists('id_opca', $data ?? [], null);
        $this->setIfExists('id_parent', $data ?? [], null);
        $this->setIfExists('statut_facturation', $data ?? [], null);
        $this->setIfExists('id_action_de_formation', $data ?? [], null);
        $this->setIfExists('id_centre_de_formation', $data ?? [], null);
        $this->setIfExists('type', $data ?? [], null);
        $this->setIfExists('echue_non_reglee', $data ?? [], null);
        $this->setIfExists('date_emission', $data ?? [], null);
        $this->setIfExists('date_paiement', $data ?? [], null);
        $this->setIfExists('date_echeance', $data ?? [], null);
        $this->setIfExists('trashed', $data ?? [], null);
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

        $allowedValues = self::getTypeAllowableValues();
        if (!is_null($this->container['type']) && !in_array($this->container['type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'type', must be one of '%s'",
                $this->container['type'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getTrashedAllowableValues();
        if (!is_null($this->container['trashed']) && !in_array($this->container['trashed'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'trashed', must be one of '%s'",
                $this->container['trashed'],
                implode("', '", $allowedValues)
            );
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
     * @return int[]|null
     */
    public function getId(): ?array
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param int[]|null $id Entiers séparés par des virgules : une valeur non entière, seule ou dans une liste, ne retourne aucune facture.
     *
     * @return $this
     */
    public function setId(?array $id): static
    {
        if (is_null($id)) {
            throw new InvalidArgumentException('non-nullable id cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * Gets numero_complet
     *
     * @return string[]|null
     */
    public function getNumeroComplet(): ?array
    {
        return $this->container['numero_complet'];
    }

    /**
     * Sets numero_complet
     *
     * @param string[]|null $numero_complet Valeur exacte. Plusieurs valeurs séparées par des virgules.
     *
     * @return $this
     */
    public function setNumeroComplet(?array $numero_complet): static
    {
        if (is_null($numero_complet)) {
            throw new InvalidArgumentException('non-nullable numero_complet cannot be null');
        }
        $this->container['numero_complet'] = $numero_complet;

        return $this;
    }

    /**
     * Gets id_entreprise
     *
     * @return int[]|null
     */
    public function getIdEntreprise(): ?array
    {
        return $this->container['id_entreprise'];
    }

    /**
     * Sets id_entreprise
     *
     * @param int[]|null $id_entreprise Entreprise destinataire de la facture. Entiers séparés par des virgules : une valeur non entière, seule ou dans une liste, ne retourne aucune facture.
     *
     * @return $this
     */
    public function setIdEntreprise(?array $id_entreprise): static
    {
        if (is_null($id_entreprise)) {
            throw new InvalidArgumentException('non-nullable id_entreprise cannot be null');
        }
        $this->container['id_entreprise'] = $id_entreprise;

        return $this;
    }

    /**
     * Gets participant_id
     *
     * @return int[]|null
     */
    public function getParticipantId(): ?array
    {
        return $this->container['participant_id'];
    }

    /**
     * Sets participant_id
     *
     * @param int[]|null $participant_id Participant destinataire de la facture. Entiers séparés par des virgules : une valeur non entière, seule ou dans une liste, ne retourne aucune facture.
     *
     * @return $this
     */
    public function setParticipantId(?array $participant_id): static
    {
        if (is_null($participant_id)) {
            throw new InvalidArgumentException('non-nullable participant_id cannot be null');
        }
        $this->container['participant_id'] = $participant_id;

        return $this;
    }

    /**
     * Gets id_opca
     *
     * @return int[]|null
     */
    public function getIdOpca(): ?array
    {
        return $this->container['id_opca'];
    }

    /**
     * Sets id_opca
     *
     * @param int[]|null $id_opca Financeur destinataire de la facture. Entiers séparés par des virgules : une valeur non entière, seule ou dans une liste, ne retourne aucune facture.
     *
     * @return $this
     */
    public function setIdOpca(?array $id_opca): static
    {
        if (is_null($id_opca)) {
            throw new InvalidArgumentException('non-nullable id_opca cannot be null');
        }
        $this->container['id_opca'] = $id_opca;

        return $this;
    }

    /**
     * Gets id_parent
     *
     * @return int[]|null
     */
    public function getIdParent(): ?array
    {
        return $this->container['id_parent'];
    }

    /**
     * Sets id_parent
     *
     * @param int[]|null $id_parent Facture annulée par l'avoir : retourne les avoirs de ces factures. Entiers séparés par des virgules : une valeur non entière, seule ou dans une liste, ne retourne aucune facture.
     *
     * @return $this
     */
    public function setIdParent(?array $id_parent): static
    {
        if (is_null($id_parent)) {
            throw new InvalidArgumentException('non-nullable id_parent cannot be null');
        }
        $this->container['id_parent'] = $id_parent;

        return $this;
    }

    /**
     * Gets statut_facturation
     *
     * @return string[]|null
     */
    public function getStatutFacturation(): ?array
    {
        return $this->container['statut_facturation'];
    }

    /**
     * Sets statut_facturation
     *
     * @param string[]|null $statut_facturation Statut de facturation : `draft` pour un brouillon, `pending` pour une facture en attente, `validated` pour une facture validée. Plusieurs valeurs séparées par des virgules. Une autre valeur ne retourne aucune facture.
     *
     * @return $this
     */
    public function setStatutFacturation(?array $statut_facturation): static
    {
        if (is_null($statut_facturation)) {
            throw new InvalidArgumentException('non-nullable statut_facturation cannot be null');
        }
        $allowedValues = self::getStatutFacturationAllowableValues();
        if (array_diff($statut_facturation, $allowedValues)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value for 'statut_facturation', must be one of '%s'",
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['statut_facturation'] = $statut_facturation;

        return $this;
    }

    /**
     * Gets id_action_de_formation
     *
     * @return int[]|null
     */
    public function getIdActionDeFormation(): ?array
    {
        return $this->container['id_action_de_formation'];
    }

    /**
     * Sets id_action_de_formation
     *
     * @param int[]|null $id_action_de_formation Factures dont au moins une ligne porte sur cette action de formation. Entiers séparés par des virgules : une valeur non entière, seule ou dans une liste, ne retourne aucune facture.
     *
     * @return $this
     */
    public function setIdActionDeFormation(?array $id_action_de_formation): static
    {
        if (is_null($id_action_de_formation)) {
            throw new InvalidArgumentException('non-nullable id_action_de_formation cannot be null');
        }
        $this->container['id_action_de_formation'] = $id_action_de_formation;

        return $this;
    }

    /**
     * Gets id_centre_de_formation
     *
     * @return int[]|null
     */
    public function getIdCentreDeFormation(): ?array
    {
        return $this->container['id_centre_de_formation'];
    }

    /**
     * Sets id_centre_de_formation
     *
     * @param int[]|null $id_centre_de_formation Le centre Global se filtre avec `0`, il n'est jamais ajouté aux autres centres. Entiers séparés par des virgules : une valeur non entière, seule ou dans une liste, ne retourne aucune facture.
     *
     * @return $this
     */
    public function setIdCentreDeFormation(?array $id_centre_de_formation): static
    {
        if (is_null($id_centre_de_formation)) {
            throw new InvalidArgumentException('non-nullable id_centre_de_formation cannot be null');
        }
        $this->container['id_centre_de_formation'] = $id_centre_de_formation;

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
     * @param string|null $type `facture` ne retourne que les factures, `avoir` que les avoirs. Une seule valeur est acceptée : une autre valeur ne retourne aucune facture. Sans ce filtre, factures et avoirs sont mélangés.
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        if (is_null($type)) {
            throw new InvalidArgumentException('non-nullable type cannot be null');
        }
        $allowedValues = self::getTypeAllowableValues();
        if (!in_array($type, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'type', must be one of '%s'",
                    $type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * Gets echue_non_reglee
     *
     * @return bool|null
     */
    public function getEchueNonReglee(): ?bool
    {
        return $this->container['echue_non_reglee'];
    }

    /**
     * Sets echue_non_reglee
     *
     * @param bool|null $echue_non_reglee `true` ne retourne que les factures échues non réglées, `false` toutes les autres, avoirs compris. Une facture est échue non réglée quand elle n'est ni payée (sans `date_paiement`) ni perdue (sans `date_perte`), n'est pas un avoir, et que sa `date_echeance` est antérieure à aujourd'hui. Une facture sans `date_echeance` payable en plusieurs fois l'est aussi quand aucun règlement n'est enregistré et que sa `date_emission` est antérieure à aujourd'hui. Une autre valeur que `true`, `false`, `1` ou `0` ne retourne aucune facture.
     *
     * @return $this
     */
    public function setEchueNonReglee(?bool $echue_non_reglee): static
    {
        if (is_null($echue_non_reglee)) {
            throw new InvalidArgumentException('non-nullable echue_non_reglee cannot be null');
        }
        $this->container['echue_non_reglee'] = $echue_non_reglee;

        return $this;
    }

    /**
     * Gets date_emission
     *
     * @return string[]|null
     */
    public function getDateEmission(): ?array
    {
        return $this->container['date_emission'];
    }

    /**
     * Sets date_emission
     *
     * @param string[]|null $date_emission Date (`2026-01-31`) ou date et heure (`2026-01-31 09:00:00`), précédée d'un opérateur `>=`, `<=`, `>`, `<`, `=` ou `<>`. Sans opérateur, recherche par préfixe (`2026`, `2026-01`). Une valeur qui n'est pas une date ne renvoie rien. Pour encadrer une période, séparer les conditions par une virgule : `filter[date_emission]=>=2026-01-01,<=2026-12-31`. Une date mal formée (`31/01/2026`) ne retourne aucune facture, sans erreur.
     *
     * @return $this
     */
    public function setDateEmission(?array $date_emission): static
    {
        if (is_null($date_emission)) {
            throw new InvalidArgumentException('non-nullable date_emission cannot be null');
        }
        $this->container['date_emission'] = $date_emission;

        return $this;
    }

    /**
     * Gets date_paiement
     *
     * @return string[]|null
     */
    public function getDatePaiement(): ?array
    {
        return $this->container['date_paiement'];
    }

    /**
     * Sets date_paiement
     *
     * @param string[]|null $date_paiement Date (`2026-01-31`) ou date et heure (`2026-01-31 09:00:00`), précédée d'un opérateur `>=`, `<=`, `>`, `<`, `=` ou `<>`. Sans opérateur, recherche par préfixe (`2026`, `2026-01`). Une valeur qui n'est pas une date ne renvoie rien. Pour encadrer une période, séparer les conditions par une virgule : `filter[date_paiement]=>=2026-01-01,<=2026-12-31`. Une facture non payée n'a pas de `date_paiement` : elle n'est retournée par aucun filtre sur cette date. Une date mal formée (`31/01/2026`) ne retourne aucune facture, sans erreur.
     *
     * @return $this
     */
    public function setDatePaiement(?array $date_paiement): static
    {
        if (is_null($date_paiement)) {
            throw new InvalidArgumentException('non-nullable date_paiement cannot be null');
        }
        $this->container['date_paiement'] = $date_paiement;

        return $this;
    }

    /**
     * Gets date_echeance
     *
     * @return string[]|null
     */
    public function getDateEcheance(): ?array
    {
        return $this->container['date_echeance'];
    }

    /**
     * Sets date_echeance
     *
     * @param string[]|null $date_echeance Date (`2026-01-31`) ou date et heure (`2026-01-31 09:00:00`), précédée d'un opérateur `>=`, `<=`, `>`, `<`, `=` ou `<>`. Sans opérateur, recherche par préfixe (`2026`, `2026-01`). Une valeur qui n'est pas une date ne renvoie rien. Pour encadrer une période, séparer les conditions par une virgule : `filter[date_echeance]=>=2026-01-01,<=2026-12-31`. Une date mal formée (`31/01/2026`) ne retourne aucune facture, sans erreur.
     *
     * @return $this
     */
    public function setDateEcheance(?array $date_echeance): static
    {
        if (is_null($date_echeance)) {
            throw new InvalidArgumentException('non-nullable date_echeance cannot be null');
        }
        $this->container['date_echeance'] = $date_echeance;

        return $this;
    }

    /**
     * Gets trashed
     *
     * @return string|null
     */
    public function getTrashed(): ?string
    {
        return $this->container['trashed'];
    }

    /**
     * Sets trashed
     *
     * @param string|null $trashed Sans ce filtre, les fiches supprimées sont exclues : `with` les inclut, `only` ne renvoie qu'elles.
     *
     * @return $this
     */
    public function setTrashed(?string $trashed): static
    {
        if (is_null($trashed)) {
            throw new InvalidArgumentException('non-nullable trashed cannot be null');
        }
        $allowedValues = self::getTrashedAllowableValues();
        if (!in_array($trashed, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'trashed', must be one of '%s'",
                    $trashed,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['trashed'] = $trashed;

        return $this;
    }

    /**
     * Gets created_at
     *
     * @return string[]|null
     */
    public function getCreatedAt(): ?array
    {
        return $this->container['created_at'];
    }

    /**
     * Sets created_at
     *
     * @param string[]|null $created_at Date (`2026-01-31`) ou date et heure (`2026-01-31 09:00:00`), précédée d'un opérateur `>=`, `<=`, `>`, `<`, `=` ou `<>`. Sans opérateur, recherche par préfixe (`2026`, `2026-01`). Une valeur qui n'est pas une date ne renvoie rien. Pour encadrer une période, séparer les conditions par une virgule : `filter[created_at]=>=2026-01-01,<=2026-12-31`.
     *
     * @return $this
     */
    public function setCreatedAt(?array $created_at): static
    {
        if (is_null($created_at)) {
            throw new InvalidArgumentException('non-nullable created_at cannot be null');
        }
        $this->container['created_at'] = $created_at;

        return $this;
    }

    /**
     * Gets updated_at
     *
     * @return string[]|null
     */
    public function getUpdatedAt(): ?array
    {
        return $this->container['updated_at'];
    }

    /**
     * Sets updated_at
     *
     * @param string[]|null $updated_at Date (`2026-01-31`) ou date et heure (`2026-01-31 09:00:00`), précédée d'un opérateur `>=`, `<=`, `>`, `<`, `=` ou `<>`. Sans opérateur, recherche par préfixe (`2026`, `2026-01`). Une valeur qui n'est pas une date ne renvoie rien. Pour encadrer une période, séparer les conditions par une virgule : `filter[updated_at]=>=2026-01-01,<=2026-12-31`.
     *
     * @return $this
     */
    public function setUpdatedAt(?array $updated_at): static
    {
        if (is_null($updated_at)) {
            throw new InvalidArgumentException('non-nullable updated_at cannot be null');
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


