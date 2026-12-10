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
 * Facture Class Doc Comment
 *
 * Generated from the Dendreo OpenAPI specification, do not edit manually.
 *
 * @description Les champs additionnels du compte sont ajoutés à la ressource, sous leur nom de champ.
 * @package  Dbout\DendreoSdk
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class Facture implements ModelInterface, ArrayAccess, JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static string $openAPIModelName = 'Facture';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var array<string, string>
      */
    protected static array $openAPITypes = [
        'id' => 'int',
        'type' => 'string',
        'numero' => 'int',
        'numero_complet' => 'string',
        'numero_perso' => 'string',
        'interne' => 'bool',
        'statut_facturation' => 'string',
        'niveau_detail' => 'string',
        'id_centre_de_formation' => 'int',
        'id_entreprise' => 'int',
        'participant_id' => 'int',
        'id_opca' => 'int',
        'id_avoir' => 'int',
        'id_parent' => 'int',
        'id_doc_type' => 'int',
        'bank_account_id' => 'int',
        'raison_sociale' => 'string',
        'adresse' => 'string',
        'code_postal' => 'string',
        'ville' => 'string',
        'pays_alpha2' => 'string',
        'siret' => 'string',
        'num_tva_intra' => 'string',
        'reference_acheteur' => 'string',
        'remarque' => 'string',
        'montant_total_ht' => 'float',
        'montant_total_ttc' => 'float',
        'montant_paiements' => 'float',
        'montant_paiements_en_attente' => 'float',
        'montant_finance' => 'float',
        'montant_finance_hors_formation' => 'float',
        'montant_refacture' => 'float',
        'taux_tva' => 'float[]',
        'type_financement' => 'string[]',
        'montant_total_du' => 'float',
        'montant_total_paiements' => 'float',
        'montant_total_paiements_en_attente' => 'float',
        'remise' => 'float',
        'montant_total_tva' => 'float',
        'pourcentage_paiement' => 'float',
        'devise' => 'string',
        'public_url' => 'string',
        'compte_cible' => 'string',
        'compte_cible_auxiliaire' => 'string',
        'categorie_operation' => 'string',
        'pays' => 'string',
        'date_export_vente' => 'string',
        'last_export_comptable_id' => 'int',
        'instruction_paiement' => 'string',
        'delai_jour' => 'string',
        'reference_paiement' => 'string',
        'date_emission' => '\DateTime',
        'date_operation' => '\DateTime',
        'date_echeance' => '\DateTime',
        'date_paiement' => '\DateTime',
        'date_perte' => '\DateTime',
        'date_envoi' => '\DateTime',
        'date_envoi_duplicata' => '\DateTime',
        'id_niveau_relance' => 'int',
        'commentaires_niveau_relance' => 'string',
        'date_relance_1' => 'string',
        'date_relance_2' => 'string',
        'date_mise_demeure' => 'string',
        'date_export_reglement' => 'string',
        'submitted_to_chorus_pro' => 'bool',
        'legal_scheme' => 'string',
        'legal_identifier' => 'string',
        'peppol_scheme' => 'string',
        'peppol_identifier' => 'string',
        'e_invoice_provider_id' => 'int',
        'e_invoice_external_id' => 'string',
        'e_invoice_status' => 'string',
        'e_invoice_external_status' => 'string',
        'e_invoice_error_reason' => 'string',
        'e_invoice_external_error_reason' => 'string',
        'e_reporting_flow' => 'string',
        'e_reporting_last_declared_flow' => 'string',
        'e_reporting_status' => 'string',
        'e_reporting_error_reason' => 'string',
        'created_at' => '\DateTime',
        'id_add' => 'int',
        'updated_at' => '\DateTime',
        'id_edit' => 'int',
        'deleted_at' => '\DateTime',
        'id_delete' => 'int',
        'entreprise' => '\Dbout\DendreoSdk\Model\Entreprise',
        'participant' => '\Dbout\DendreoSdk\Model\Participant',
        'financeur' => '\Dbout\DendreoSdk\Model\Financeur',
        'centre_de_formation' => '\Dbout\DendreoSdk\Model\CentresDeFormation',
        'facture_origine' => '\Dbout\DendreoSdk\Model\Facture',
        'details' => '\Dbout\DendreoSdk\Model\FactureDesc[]',
        'reglements' => '\Dbout\DendreoSdk\Model\Payment[]',
        'financements' => '\Dbout\DendreoSdk\Model\Financement[]',
        'factur_x_generable' => 'bool',
        'factur_x_pdf_generation_error_messages' => 'string[]'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var array<string, string|null>
      */
    protected static array $openAPIFormats = [
        'id' => null,
        'type' => null,
        'numero' => null,
        'numero_complet' => null,
        'numero_perso' => null,
        'interne' => null,
        'statut_facturation' => null,
        'niveau_detail' => null,
        'id_centre_de_formation' => null,
        'id_entreprise' => null,
        'participant_id' => null,
        'id_opca' => null,
        'id_avoir' => null,
        'id_parent' => null,
        'id_doc_type' => null,
        'bank_account_id' => null,
        'raison_sociale' => null,
        'adresse' => null,
        'code_postal' => null,
        'ville' => null,
        'pays_alpha2' => null,
        'siret' => null,
        'num_tva_intra' => null,
        'reference_acheteur' => null,
        'remarque' => null,
        'montant_total_ht' => null,
        'montant_total_ttc' => null,
        'montant_paiements' => null,
        'montant_paiements_en_attente' => null,
        'montant_finance' => null,
        'montant_finance_hors_formation' => null,
        'montant_refacture' => null,
        'taux_tva' => null,
        'type_financement' => null,
        'montant_total_du' => null,
        'montant_total_paiements' => null,
        'montant_total_paiements_en_attente' => null,
        'remise' => null,
        'montant_total_tva' => null,
        'pourcentage_paiement' => null,
        'devise' => null,
        'public_url' => null,
        'compte_cible' => null,
        'compte_cible_auxiliaire' => null,
        'categorie_operation' => null,
        'pays' => null,
        'date_export_vente' => null,
        'last_export_comptable_id' => null,
        'instruction_paiement' => null,
        'delai_jour' => null,
        'reference_paiement' => null,
        'date_emission' => 'date-time',
        'date_operation' => 'date',
        'date_echeance' => 'date-time',
        'date_paiement' => 'date',
        'date_perte' => 'date',
        'date_envoi' => 'date-time',
        'date_envoi_duplicata' => 'date-time',
        'id_niveau_relance' => null,
        'commentaires_niveau_relance' => null,
        'date_relance_1' => null,
        'date_relance_2' => null,
        'date_mise_demeure' => null,
        'date_export_reglement' => null,
        'submitted_to_chorus_pro' => null,
        'legal_scheme' => null,
        'legal_identifier' => null,
        'peppol_scheme' => null,
        'peppol_identifier' => null,
        'e_invoice_provider_id' => null,
        'e_invoice_external_id' => null,
        'e_invoice_status' => null,
        'e_invoice_external_status' => null,
        'e_invoice_error_reason' => null,
        'e_invoice_external_error_reason' => null,
        'e_reporting_flow' => null,
        'e_reporting_last_declared_flow' => null,
        'e_reporting_status' => null,
        'e_reporting_error_reason' => null,
        'created_at' => 'date-time',
        'id_add' => null,
        'updated_at' => 'date-time',
        'id_edit' => null,
        'deleted_at' => 'date-time',
        'id_delete' => null,
        'entreprise' => null,
        'participant' => null,
        'financeur' => null,
        'centre_de_formation' => null,
        'facture_origine' => null,
        'details' => null,
        'reglements' => null,
        'financements' => null,
        'factur_x_generable' => null,
        'factur_x_pdf_generation_error_messages' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var array<string, bool>
      */
    protected static array $openAPINullables = [
        'id' => false,
        'type' => false,
        'numero' => false,
        'numero_complet' => false,
        'numero_perso' => true,
        'interne' => false,
        'statut_facturation' => false,
        'niveau_detail' => false,
        'id_centre_de_formation' => false,
        'id_entreprise' => false,
        'participant_id' => true,
        'id_opca' => false,
        'id_avoir' => false,
        'id_parent' => true,
        'id_doc_type' => true,
        'bank_account_id' => true,
        'raison_sociale' => false,
        'adresse' => false,
        'code_postal' => false,
        'ville' => false,
        'pays_alpha2' => false,
        'siret' => false,
        'num_tva_intra' => false,
        'reference_acheteur' => false,
        'remarque' => false,
        'montant_total_ht' => false,
        'montant_total_ttc' => false,
        'montant_paiements' => false,
        'montant_paiements_en_attente' => false,
        'montant_finance' => false,
        'montant_finance_hors_formation' => false,
        'montant_refacture' => false,
        'taux_tva' => false,
        'type_financement' => false,
        'montant_total_du' => false,
        'montant_total_paiements' => false,
        'montant_total_paiements_en_attente' => false,
        'remise' => false,
        'montant_total_tva' => false,
        'pourcentage_paiement' => false,
        'devise' => false,
        'public_url' => true,
        'compte_cible' => false,
        'compte_cible_auxiliaire' => true,
        'categorie_operation' => false,
        'pays' => false,
        'date_export_vente' => true,
        'last_export_comptable_id' => true,
        'instruction_paiement' => false,
        'delai_jour' => true,
        'reference_paiement' => false,
        'date_emission' => true,
        'date_operation' => true,
        'date_echeance' => true,
        'date_paiement' => true,
        'date_perte' => true,
        'date_envoi' => true,
        'date_envoi_duplicata' => true,
        'id_niveau_relance' => false,
        'commentaires_niveau_relance' => true,
        'date_relance_1' => true,
        'date_relance_2' => true,
        'date_mise_demeure' => true,
        'date_export_reglement' => true,
        'submitted_to_chorus_pro' => false,
        'legal_scheme' => true,
        'legal_identifier' => true,
        'peppol_scheme' => true,
        'peppol_identifier' => true,
        'e_invoice_provider_id' => true,
        'e_invoice_external_id' => true,
        'e_invoice_status' => true,
        'e_invoice_external_status' => true,
        'e_invoice_error_reason' => true,
        'e_invoice_external_error_reason' => true,
        'e_reporting_flow' => true,
        'e_reporting_last_declared_flow' => true,
        'e_reporting_status' => true,
        'e_reporting_error_reason' => true,
        'created_at' => true,
        'id_add' => false,
        'updated_at' => true,
        'id_edit' => false,
        'deleted_at' => true,
        'id_delete' => true,
        'entreprise' => true,
        'participant' => true,
        'financeur' => true,
        'centre_de_formation' => true,
        'facture_origine' => true,
        'details' => false,
        'reglements' => false,
        'financements' => false,
        'factur_x_generable' => true,
        'factur_x_pdf_generation_error_messages' => false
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
        'type' => 'type',
        'numero' => 'numero',
        'numero_complet' => 'numero_complet',
        'numero_perso' => 'numero_perso',
        'interne' => 'interne',
        'statut_facturation' => 'statut_facturation',
        'niveau_detail' => 'niveau_detail',
        'id_centre_de_formation' => 'id_centre_de_formation',
        'id_entreprise' => 'id_entreprise',
        'participant_id' => 'participant_id',
        'id_opca' => 'id_opca',
        'id_avoir' => 'id_avoir',
        'id_parent' => 'id_parent',
        'id_doc_type' => 'id_doc_type',
        'bank_account_id' => 'bank_account_id',
        'raison_sociale' => 'raison_sociale',
        'adresse' => 'adresse',
        'code_postal' => 'code_postal',
        'ville' => 'ville',
        'pays_alpha2' => 'pays_alpha2',
        'siret' => 'siret',
        'num_tva_intra' => 'num_tva_intra',
        'reference_acheteur' => 'reference_acheteur',
        'remarque' => 'remarque',
        'montant_total_ht' => 'montant_total_ht',
        'montant_total_ttc' => 'montant_total_ttc',
        'montant_paiements' => 'montant_paiements',
        'montant_paiements_en_attente' => 'montant_paiements_en_attente',
        'montant_finance' => 'montant_finance',
        'montant_finance_hors_formation' => 'montant_finance_hors_formation',
        'montant_refacture' => 'montant_refacture',
        'taux_tva' => 'taux_tva',
        'type_financement' => 'type_financement',
        'montant_total_du' => 'montant_total_du',
        'montant_total_paiements' => 'montant_total_paiements',
        'montant_total_paiements_en_attente' => 'montant_total_paiements_en_attente',
        'remise' => 'remise',
        'montant_total_tva' => 'montant_total_tva',
        'pourcentage_paiement' => 'pourcentage_paiement',
        'devise' => 'devise',
        'public_url' => 'public_url',
        'compte_cible' => 'compte_cible',
        'compte_cible_auxiliaire' => 'compte_cible_auxiliaire',
        'categorie_operation' => 'categorie_operation',
        'pays' => 'pays',
        'date_export_vente' => 'date_export_vente',
        'last_export_comptable_id' => 'last_export_comptable_id',
        'instruction_paiement' => 'instruction_paiement',
        'delai_jour' => 'delai_jour',
        'reference_paiement' => 'reference_paiement',
        'date_emission' => 'date_emission',
        'date_operation' => 'date_operation',
        'date_echeance' => 'date_echeance',
        'date_paiement' => 'date_paiement',
        'date_perte' => 'date_perte',
        'date_envoi' => 'date_envoi',
        'date_envoi_duplicata' => 'date_envoi_duplicata',
        'id_niveau_relance' => 'id_niveau_relance',
        'commentaires_niveau_relance' => 'commentaires_niveau_relance',
        'date_relance_1' => 'date_relance_1',
        'date_relance_2' => 'date_relance_2',
        'date_mise_demeure' => 'date_mise_demeure',
        'date_export_reglement' => 'date_export_reglement',
        'submitted_to_chorus_pro' => 'submitted_to_chorus_pro',
        'legal_scheme' => 'legal_scheme',
        'legal_identifier' => 'legal_identifier',
        'peppol_scheme' => 'peppol_scheme',
        'peppol_identifier' => 'peppol_identifier',
        'e_invoice_provider_id' => 'e_invoice_provider_id',
        'e_invoice_external_id' => 'e_invoice_external_id',
        'e_invoice_status' => 'e_invoice_status',
        'e_invoice_external_status' => 'e_invoice_external_status',
        'e_invoice_error_reason' => 'e_invoice_error_reason',
        'e_invoice_external_error_reason' => 'e_invoice_external_error_reason',
        'e_reporting_flow' => 'e_reporting_flow',
        'e_reporting_last_declared_flow' => 'e_reporting_last_declared_flow',
        'e_reporting_status' => 'e_reporting_status',
        'e_reporting_error_reason' => 'e_reporting_error_reason',
        'created_at' => 'created_at',
        'id_add' => 'id_add',
        'updated_at' => 'updated_at',
        'id_edit' => 'id_edit',
        'deleted_at' => 'deleted_at',
        'id_delete' => 'id_delete',
        'entreprise' => 'entreprise',
        'participant' => 'participant',
        'financeur' => 'financeur',
        'centre_de_formation' => 'centre_de_formation',
        'facture_origine' => 'facture_origine',
        'details' => 'details',
        'reglements' => 'reglements',
        'financements' => 'financements',
        'factur_x_generable' => 'factur_x_generable',
        'factur_x_pdf_generation_error_messages' => 'factur_x_pdf_generation_error_messages'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'type' => 'setType',
        'numero' => 'setNumero',
        'numero_complet' => 'setNumeroComplet',
        'numero_perso' => 'setNumeroPerso',
        'interne' => 'setInterne',
        'statut_facturation' => 'setStatutFacturation',
        'niveau_detail' => 'setNiveauDetail',
        'id_centre_de_formation' => 'setIdCentreDeFormation',
        'id_entreprise' => 'setIdEntreprise',
        'participant_id' => 'setParticipantId',
        'id_opca' => 'setIdOpca',
        'id_avoir' => 'setIdAvoir',
        'id_parent' => 'setIdParent',
        'id_doc_type' => 'setIdDocType',
        'bank_account_id' => 'setBankAccountId',
        'raison_sociale' => 'setRaisonSociale',
        'adresse' => 'setAdresse',
        'code_postal' => 'setCodePostal',
        'ville' => 'setVille',
        'pays_alpha2' => 'setPaysAlpha2',
        'siret' => 'setSiret',
        'num_tva_intra' => 'setNumTvaIntra',
        'reference_acheteur' => 'setReferenceAcheteur',
        'remarque' => 'setRemarque',
        'montant_total_ht' => 'setMontantTotalHt',
        'montant_total_ttc' => 'setMontantTotalTtc',
        'montant_paiements' => 'setMontantPaiements',
        'montant_paiements_en_attente' => 'setMontantPaiementsEnAttente',
        'montant_finance' => 'setMontantFinance',
        'montant_finance_hors_formation' => 'setMontantFinanceHorsFormation',
        'montant_refacture' => 'setMontantRefacture',
        'taux_tva' => 'setTauxTva',
        'type_financement' => 'setTypeFinancement',
        'montant_total_du' => 'setMontantTotalDu',
        'montant_total_paiements' => 'setMontantTotalPaiements',
        'montant_total_paiements_en_attente' => 'setMontantTotalPaiementsEnAttente',
        'remise' => 'setRemise',
        'montant_total_tva' => 'setMontantTotalTva',
        'pourcentage_paiement' => 'setPourcentagePaiement',
        'devise' => 'setDevise',
        'public_url' => 'setPublicUrl',
        'compte_cible' => 'setCompteCible',
        'compte_cible_auxiliaire' => 'setCompteCibleAuxiliaire',
        'categorie_operation' => 'setCategorieOperation',
        'pays' => 'setPays',
        'date_export_vente' => 'setDateExportVente',
        'last_export_comptable_id' => 'setLastExportComptableId',
        'instruction_paiement' => 'setInstructionPaiement',
        'delai_jour' => 'setDelaiJour',
        'reference_paiement' => 'setReferencePaiement',
        'date_emission' => 'setDateEmission',
        'date_operation' => 'setDateOperation',
        'date_echeance' => 'setDateEcheance',
        'date_paiement' => 'setDatePaiement',
        'date_perte' => 'setDatePerte',
        'date_envoi' => 'setDateEnvoi',
        'date_envoi_duplicata' => 'setDateEnvoiDuplicata',
        'id_niveau_relance' => 'setIdNiveauRelance',
        'commentaires_niveau_relance' => 'setCommentairesNiveauRelance',
        'date_relance_1' => 'setDateRelance1',
        'date_relance_2' => 'setDateRelance2',
        'date_mise_demeure' => 'setDateMiseDemeure',
        'date_export_reglement' => 'setDateExportReglement',
        'submitted_to_chorus_pro' => 'setSubmittedToChorusPro',
        'legal_scheme' => 'setLegalScheme',
        'legal_identifier' => 'setLegalIdentifier',
        'peppol_scheme' => 'setPeppolScheme',
        'peppol_identifier' => 'setPeppolIdentifier',
        'e_invoice_provider_id' => 'setEInvoiceProviderId',
        'e_invoice_external_id' => 'setEInvoiceExternalId',
        'e_invoice_status' => 'setEInvoiceStatus',
        'e_invoice_external_status' => 'setEInvoiceExternalStatus',
        'e_invoice_error_reason' => 'setEInvoiceErrorReason',
        'e_invoice_external_error_reason' => 'setEInvoiceExternalErrorReason',
        'e_reporting_flow' => 'setEReportingFlow',
        'e_reporting_last_declared_flow' => 'setEReportingLastDeclaredFlow',
        'e_reporting_status' => 'setEReportingStatus',
        'e_reporting_error_reason' => 'setEReportingErrorReason',
        'created_at' => 'setCreatedAt',
        'id_add' => 'setIdAdd',
        'updated_at' => 'setUpdatedAt',
        'id_edit' => 'setIdEdit',
        'deleted_at' => 'setDeletedAt',
        'id_delete' => 'setIdDelete',
        'entreprise' => 'setEntreprise',
        'participant' => 'setParticipant',
        'financeur' => 'setFinanceur',
        'centre_de_formation' => 'setCentreDeFormation',
        'facture_origine' => 'setFactureOrigine',
        'details' => 'setDetails',
        'reglements' => 'setReglements',
        'financements' => 'setFinancements',
        'factur_x_generable' => 'setFacturXGenerable',
        'factur_x_pdf_generation_error_messages' => 'setFacturXPdfGenerationErrorMessages'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'type' => 'getType',
        'numero' => 'getNumero',
        'numero_complet' => 'getNumeroComplet',
        'numero_perso' => 'getNumeroPerso',
        'interne' => 'getInterne',
        'statut_facturation' => 'getStatutFacturation',
        'niveau_detail' => 'getNiveauDetail',
        'id_centre_de_formation' => 'getIdCentreDeFormation',
        'id_entreprise' => 'getIdEntreprise',
        'participant_id' => 'getParticipantId',
        'id_opca' => 'getIdOpca',
        'id_avoir' => 'getIdAvoir',
        'id_parent' => 'getIdParent',
        'id_doc_type' => 'getIdDocType',
        'bank_account_id' => 'getBankAccountId',
        'raison_sociale' => 'getRaisonSociale',
        'adresse' => 'getAdresse',
        'code_postal' => 'getCodePostal',
        'ville' => 'getVille',
        'pays_alpha2' => 'getPaysAlpha2',
        'siret' => 'getSiret',
        'num_tva_intra' => 'getNumTvaIntra',
        'reference_acheteur' => 'getReferenceAcheteur',
        'remarque' => 'getRemarque',
        'montant_total_ht' => 'getMontantTotalHt',
        'montant_total_ttc' => 'getMontantTotalTtc',
        'montant_paiements' => 'getMontantPaiements',
        'montant_paiements_en_attente' => 'getMontantPaiementsEnAttente',
        'montant_finance' => 'getMontantFinance',
        'montant_finance_hors_formation' => 'getMontantFinanceHorsFormation',
        'montant_refacture' => 'getMontantRefacture',
        'taux_tva' => 'getTauxTva',
        'type_financement' => 'getTypeFinancement',
        'montant_total_du' => 'getMontantTotalDu',
        'montant_total_paiements' => 'getMontantTotalPaiements',
        'montant_total_paiements_en_attente' => 'getMontantTotalPaiementsEnAttente',
        'remise' => 'getRemise',
        'montant_total_tva' => 'getMontantTotalTva',
        'pourcentage_paiement' => 'getPourcentagePaiement',
        'devise' => 'getDevise',
        'public_url' => 'getPublicUrl',
        'compte_cible' => 'getCompteCible',
        'compte_cible_auxiliaire' => 'getCompteCibleAuxiliaire',
        'categorie_operation' => 'getCategorieOperation',
        'pays' => 'getPays',
        'date_export_vente' => 'getDateExportVente',
        'last_export_comptable_id' => 'getLastExportComptableId',
        'instruction_paiement' => 'getInstructionPaiement',
        'delai_jour' => 'getDelaiJour',
        'reference_paiement' => 'getReferencePaiement',
        'date_emission' => 'getDateEmission',
        'date_operation' => 'getDateOperation',
        'date_echeance' => 'getDateEcheance',
        'date_paiement' => 'getDatePaiement',
        'date_perte' => 'getDatePerte',
        'date_envoi' => 'getDateEnvoi',
        'date_envoi_duplicata' => 'getDateEnvoiDuplicata',
        'id_niveau_relance' => 'getIdNiveauRelance',
        'commentaires_niveau_relance' => 'getCommentairesNiveauRelance',
        'date_relance_1' => 'getDateRelance1',
        'date_relance_2' => 'getDateRelance2',
        'date_mise_demeure' => 'getDateMiseDemeure',
        'date_export_reglement' => 'getDateExportReglement',
        'submitted_to_chorus_pro' => 'getSubmittedToChorusPro',
        'legal_scheme' => 'getLegalScheme',
        'legal_identifier' => 'getLegalIdentifier',
        'peppol_scheme' => 'getPeppolScheme',
        'peppol_identifier' => 'getPeppolIdentifier',
        'e_invoice_provider_id' => 'getEInvoiceProviderId',
        'e_invoice_external_id' => 'getEInvoiceExternalId',
        'e_invoice_status' => 'getEInvoiceStatus',
        'e_invoice_external_status' => 'getEInvoiceExternalStatus',
        'e_invoice_error_reason' => 'getEInvoiceErrorReason',
        'e_invoice_external_error_reason' => 'getEInvoiceExternalErrorReason',
        'e_reporting_flow' => 'getEReportingFlow',
        'e_reporting_last_declared_flow' => 'getEReportingLastDeclaredFlow',
        'e_reporting_status' => 'getEReportingStatus',
        'e_reporting_error_reason' => 'getEReportingErrorReason',
        'created_at' => 'getCreatedAt',
        'id_add' => 'getIdAdd',
        'updated_at' => 'getUpdatedAt',
        'id_edit' => 'getIdEdit',
        'deleted_at' => 'getDeletedAt',
        'id_delete' => 'getIdDelete',
        'entreprise' => 'getEntreprise',
        'participant' => 'getParticipant',
        'financeur' => 'getFinanceur',
        'centre_de_formation' => 'getCentreDeFormation',
        'facture_origine' => 'getFactureOrigine',
        'details' => 'getDetails',
        'reglements' => 'getReglements',
        'financements' => 'getFinancements',
        'factur_x_generable' => 'getFacturXGenerable',
        'factur_x_pdf_generation_error_messages' => 'getFacturXPdfGenerationErrorMessages'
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
        $this->setIfExists('type', $data ?? [], null);
        $this->setIfExists('numero', $data ?? [], null);
        $this->setIfExists('numero_complet', $data ?? [], null);
        $this->setIfExists('numero_perso', $data ?? [], null);
        $this->setIfExists('interne', $data ?? [], null);
        $this->setIfExists('statut_facturation', $data ?? [], null);
        $this->setIfExists('niveau_detail', $data ?? [], null);
        $this->setIfExists('id_centre_de_formation', $data ?? [], null);
        $this->setIfExists('id_entreprise', $data ?? [], null);
        $this->setIfExists('participant_id', $data ?? [], null);
        $this->setIfExists('id_opca', $data ?? [], null);
        $this->setIfExists('id_avoir', $data ?? [], null);
        $this->setIfExists('id_parent', $data ?? [], null);
        $this->setIfExists('id_doc_type', $data ?? [], null);
        $this->setIfExists('bank_account_id', $data ?? [], null);
        $this->setIfExists('raison_sociale', $data ?? [], null);
        $this->setIfExists('adresse', $data ?? [], null);
        $this->setIfExists('code_postal', $data ?? [], null);
        $this->setIfExists('ville', $data ?? [], null);
        $this->setIfExists('pays_alpha2', $data ?? [], null);
        $this->setIfExists('siret', $data ?? [], null);
        $this->setIfExists('num_tva_intra', $data ?? [], null);
        $this->setIfExists('reference_acheteur', $data ?? [], null);
        $this->setIfExists('remarque', $data ?? [], null);
        $this->setIfExists('montant_total_ht', $data ?? [], null);
        $this->setIfExists('montant_total_ttc', $data ?? [], null);
        $this->setIfExists('montant_paiements', $data ?? [], null);
        $this->setIfExists('montant_paiements_en_attente', $data ?? [], null);
        $this->setIfExists('montant_finance', $data ?? [], null);
        $this->setIfExists('montant_finance_hors_formation', $data ?? [], null);
        $this->setIfExists('montant_refacture', $data ?? [], null);
        $this->setIfExists('taux_tva', $data ?? [], null);
        $this->setIfExists('type_financement', $data ?? [], null);
        $this->setIfExists('montant_total_du', $data ?? [], null);
        $this->setIfExists('montant_total_paiements', $data ?? [], null);
        $this->setIfExists('montant_total_paiements_en_attente', $data ?? [], null);
        $this->setIfExists('remise', $data ?? [], null);
        $this->setIfExists('montant_total_tva', $data ?? [], null);
        $this->setIfExists('pourcentage_paiement', $data ?? [], null);
        $this->setIfExists('devise', $data ?? [], null);
        $this->setIfExists('public_url', $data ?? [], null);
        $this->setIfExists('compte_cible', $data ?? [], null);
        $this->setIfExists('compte_cible_auxiliaire', $data ?? [], null);
        $this->setIfExists('categorie_operation', $data ?? [], null);
        $this->setIfExists('pays', $data ?? [], null);
        $this->setIfExists('date_export_vente', $data ?? [], null);
        $this->setIfExists('last_export_comptable_id', $data ?? [], null);
        $this->setIfExists('instruction_paiement', $data ?? [], null);
        $this->setIfExists('delai_jour', $data ?? [], null);
        $this->setIfExists('reference_paiement', $data ?? [], null);
        $this->setIfExists('date_emission', $data ?? [], null);
        $this->setIfExists('date_operation', $data ?? [], null);
        $this->setIfExists('date_echeance', $data ?? [], null);
        $this->setIfExists('date_paiement', $data ?? [], null);
        $this->setIfExists('date_perte', $data ?? [], null);
        $this->setIfExists('date_envoi', $data ?? [], null);
        $this->setIfExists('date_envoi_duplicata', $data ?? [], null);
        $this->setIfExists('id_niveau_relance', $data ?? [], null);
        $this->setIfExists('commentaires_niveau_relance', $data ?? [], null);
        $this->setIfExists('date_relance_1', $data ?? [], null);
        $this->setIfExists('date_relance_2', $data ?? [], null);
        $this->setIfExists('date_mise_demeure', $data ?? [], null);
        $this->setIfExists('date_export_reglement', $data ?? [], null);
        $this->setIfExists('submitted_to_chorus_pro', $data ?? [], null);
        $this->setIfExists('legal_scheme', $data ?? [], null);
        $this->setIfExists('legal_identifier', $data ?? [], null);
        $this->setIfExists('peppol_scheme', $data ?? [], null);
        $this->setIfExists('peppol_identifier', $data ?? [], null);
        $this->setIfExists('e_invoice_provider_id', $data ?? [], null);
        $this->setIfExists('e_invoice_external_id', $data ?? [], null);
        $this->setIfExists('e_invoice_status', $data ?? [], null);
        $this->setIfExists('e_invoice_external_status', $data ?? [], null);
        $this->setIfExists('e_invoice_error_reason', $data ?? [], null);
        $this->setIfExists('e_invoice_external_error_reason', $data ?? [], null);
        $this->setIfExists('e_reporting_flow', $data ?? [], null);
        $this->setIfExists('e_reporting_last_declared_flow', $data ?? [], null);
        $this->setIfExists('e_reporting_status', $data ?? [], null);
        $this->setIfExists('e_reporting_error_reason', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('id_add', $data ?? [], null);
        $this->setIfExists('updated_at', $data ?? [], null);
        $this->setIfExists('id_edit', $data ?? [], null);
        $this->setIfExists('deleted_at', $data ?? [], null);
        $this->setIfExists('id_delete', $data ?? [], null);
        $this->setIfExists('entreprise', $data ?? [], null);
        $this->setIfExists('participant', $data ?? [], null);
        $this->setIfExists('financeur', $data ?? [], null);
        $this->setIfExists('centre_de_formation', $data ?? [], null);
        $this->setIfExists('facture_origine', $data ?? [], null);
        $this->setIfExists('details', $data ?? [], null);
        $this->setIfExists('reglements', $data ?? [], null);
        $this->setIfExists('financements', $data ?? [], null);
        $this->setIfExists('factur_x_generable', $data ?? [], null);
        $this->setIfExists('factur_x_pdf_generation_error_messages', $data ?? [], null);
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
     * @param string|null $type `facture` ou `avoir`. Un avoir annule tout ou partie de la facture désignée par `id_parent`.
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
     * Gets numero
     *
     * @return int|null
     */
    public function getNumero(): ?int
    {
        return $this->container['numero'];
    }

    /**
     * Sets numero
     *
     * @param int|null $numero numero
     *
     * @return $this
     */
    public function setNumero(?int $numero): static
    {
        if (is_null($numero)) {
            throw new InvalidArgumentException('non-nullable numero cannot be null');
        }
        $this->container['numero'] = $numero;

        return $this;
    }

    /**
     * Gets numero_complet
     *
     * @return string|null
     */
    public function getNumeroComplet(): ?string
    {
        return $this->container['numero_complet'];
    }

    /**
     * Sets numero_complet
     *
     * @param string|null $numero_complet numero_complet
     *
     * @return $this
     */
    public function setNumeroComplet(?string $numero_complet): static
    {
        if (is_null($numero_complet)) {
            throw new InvalidArgumentException('non-nullable numero_complet cannot be null');
        }
        $this->container['numero_complet'] = $numero_complet;

        return $this;
    }

    /**
     * Gets numero_perso
     *
     * @return string|null
     */
    public function getNumeroPerso(): ?string
    {
        return $this->container['numero_perso'];
    }

    /**
     * Sets numero_perso
     *
     * @param string|null $numero_perso numero_perso
     *
     * @return $this
     */
    public function setNumeroPerso(?string $numero_perso): static
    {
        if (is_null($numero_perso)) {
            array_push($this->openAPINullablesSetToNull, 'numero_perso');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('numero_perso', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['numero_perso'] = $numero_perso;

        return $this;
    }

    /**
     * Gets interne
     *
     * @return bool|null
     */
    public function getInterne(): ?bool
    {
        return $this->container['interne'];
    }

    /**
     * Sets interne
     *
     * @param bool|null $interne interne
     *
     * @return $this
     */
    public function setInterne(?bool $interne): static
    {
        if (is_null($interne)) {
            throw new InvalidArgumentException('non-nullable interne cannot be null');
        }
        $this->container['interne'] = $interne;

        return $this;
    }

    /**
     * Gets statut_facturation
     *
     * @return string|null
     */
    public function getStatutFacturation(): ?string
    {
        return $this->container['statut_facturation'];
    }

    /**
     * Sets statut_facturation
     *
     * @param string|null $statut_facturation statut_facturation
     *
     * @return $this
     */
    public function setStatutFacturation(?string $statut_facturation): static
    {
        if (is_null($statut_facturation)) {
            throw new InvalidArgumentException('non-nullable statut_facturation cannot be null');
        }
        $this->container['statut_facturation'] = $statut_facturation;

        return $this;
    }

    /**
     * Gets niveau_detail
     *
     * @return string|null
     */
    public function getNiveauDetail(): ?string
    {
        return $this->container['niveau_detail'];
    }

    /**
     * Sets niveau_detail
     *
     * @param string|null $niveau_detail niveau_detail
     *
     * @return $this
     */
    public function setNiveauDetail(?string $niveau_detail): static
    {
        if (is_null($niveau_detail)) {
            throw new InvalidArgumentException('non-nullable niveau_detail cannot be null');
        }
        $this->container['niveau_detail'] = $niveau_detail;

        return $this;
    }

    /**
     * Gets id_centre_de_formation
     *
     * @return int|null
     */
    public function getIdCentreDeFormation(): ?int
    {
        return $this->container['id_centre_de_formation'];
    }

    /**
     * Sets id_centre_de_formation
     *
     * @param int|null $id_centre_de_formation id_centre_de_formation
     *
     * @return $this
     */
    public function setIdCentreDeFormation(?int $id_centre_de_formation): static
    {
        if (is_null($id_centre_de_formation)) {
            throw new InvalidArgumentException('non-nullable id_centre_de_formation cannot be null');
        }
        $this->container['id_centre_de_formation'] = $id_centre_de_formation;

        return $this;
    }

    /**
     * Gets id_entreprise
     *
     * @return int|null
     */
    public function getIdEntreprise(): ?int
    {
        return $this->container['id_entreprise'];
    }

    /**
     * Sets id_entreprise
     *
     * @param int|null $id_entreprise id_entreprise
     *
     * @return $this
     */
    public function setIdEntreprise(?int $id_entreprise): static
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
     * @return int|null
     */
    public function getParticipantId(): ?int
    {
        return $this->container['participant_id'];
    }

    /**
     * Sets participant_id
     *
     * @param int|null $participant_id participant_id
     *
     * @return $this
     */
    public function setParticipantId(?int $participant_id): static
    {
        if (is_null($participant_id)) {
            array_push($this->openAPINullablesSetToNull, 'participant_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('participant_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['participant_id'] = $participant_id;

        return $this;
    }

    /**
     * Gets id_opca
     *
     * @return int|null
     */
    public function getIdOpca(): ?int
    {
        return $this->container['id_opca'];
    }

    /**
     * Sets id_opca
     *
     * @param int|null $id_opca id_opca
     *
     * @return $this
     */
    public function setIdOpca(?int $id_opca): static
    {
        if (is_null($id_opca)) {
            throw new InvalidArgumentException('non-nullable id_opca cannot be null');
        }
        $this->container['id_opca'] = $id_opca;

        return $this;
    }

    /**
     * Gets id_avoir
     *
     * @return int|null
     */
    public function getIdAvoir(): ?int
    {
        return $this->container['id_avoir'];
    }

    /**
     * Sets id_avoir
     *
     * @param int|null $id_avoir id_avoir
     *
     * @return $this
     */
    public function setIdAvoir(?int $id_avoir): static
    {
        if (is_null($id_avoir)) {
            throw new InvalidArgumentException('non-nullable id_avoir cannot be null');
        }
        $this->container['id_avoir'] = $id_avoir;

        return $this;
    }

    /**
     * Gets id_parent
     *
     * @return int|null
     */
    public function getIdParent(): ?int
    {
        return $this->container['id_parent'];
    }

    /**
     * Sets id_parent
     *
     * @param int|null $id_parent id_parent
     *
     * @return $this
     */
    public function setIdParent(?int $id_parent): static
    {
        if (is_null($id_parent)) {
            array_push($this->openAPINullablesSetToNull, 'id_parent');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_parent', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_parent'] = $id_parent;

        return $this;
    }

    /**
     * Gets id_doc_type
     *
     * @return int|null
     */
    public function getIdDocType(): ?int
    {
        return $this->container['id_doc_type'];
    }

    /**
     * Sets id_doc_type
     *
     * @param int|null $id_doc_type id_doc_type
     *
     * @return $this
     */
    public function setIdDocType(?int $id_doc_type): static
    {
        if (is_null($id_doc_type)) {
            array_push($this->openAPINullablesSetToNull, 'id_doc_type');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_doc_type', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_doc_type'] = $id_doc_type;

        return $this;
    }

    /**
     * Gets bank_account_id
     *
     * @return int|null
     */
    public function getBankAccountId(): ?int
    {
        return $this->container['bank_account_id'];
    }

    /**
     * Sets bank_account_id
     *
     * @param int|null $bank_account_id bank_account_id
     *
     * @return $this
     */
    public function setBankAccountId(?int $bank_account_id): static
    {
        if (is_null($bank_account_id)) {
            array_push($this->openAPINullablesSetToNull, 'bank_account_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('bank_account_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['bank_account_id'] = $bank_account_id;

        return $this;
    }

    /**
     * Gets raison_sociale
     *
     * @return string|null
     */
    public function getRaisonSociale(): ?string
    {
        return $this->container['raison_sociale'];
    }

    /**
     * Sets raison_sociale
     *
     * @param string|null $raison_sociale raison_sociale
     *
     * @return $this
     */
    public function setRaisonSociale(?string $raison_sociale): static
    {
        if (is_null($raison_sociale)) {
            throw new InvalidArgumentException('non-nullable raison_sociale cannot be null');
        }
        $this->container['raison_sociale'] = $raison_sociale;

        return $this;
    }

    /**
     * Gets adresse
     *
     * @return string|null
     */
    public function getAdresse(): ?string
    {
        return $this->container['adresse'];
    }

    /**
     * Sets adresse
     *
     * @param string|null $adresse adresse
     *
     * @return $this
     */
    public function setAdresse(?string $adresse): static
    {
        if (is_null($adresse)) {
            throw new InvalidArgumentException('non-nullable adresse cannot be null');
        }
        $this->container['adresse'] = $adresse;

        return $this;
    }

    /**
     * Gets code_postal
     *
     * @return string|null
     */
    public function getCodePostal(): ?string
    {
        return $this->container['code_postal'];
    }

    /**
     * Sets code_postal
     *
     * @param string|null $code_postal code_postal
     *
     * @return $this
     */
    public function setCodePostal(?string $code_postal): static
    {
        if (is_null($code_postal)) {
            throw new InvalidArgumentException('non-nullable code_postal cannot be null');
        }
        $this->container['code_postal'] = $code_postal;

        return $this;
    }

    /**
     * Gets ville
     *
     * @return string|null
     */
    public function getVille(): ?string
    {
        return $this->container['ville'];
    }

    /**
     * Sets ville
     *
     * @param string|null $ville ville
     *
     * @return $this
     */
    public function setVille(?string $ville): static
    {
        if (is_null($ville)) {
            throw new InvalidArgumentException('non-nullable ville cannot be null');
        }
        $this->container['ville'] = $ville;

        return $this;
    }

    /**
     * Gets pays_alpha2
     *
     * @return string|null
     */
    public function getPaysAlpha2(): ?string
    {
        return $this->container['pays_alpha2'];
    }

    /**
     * Sets pays_alpha2
     *
     * @param string|null $pays_alpha2 pays_alpha2
     *
     * @return $this
     */
    public function setPaysAlpha2(?string $pays_alpha2): static
    {
        if (is_null($pays_alpha2)) {
            throw new InvalidArgumentException('non-nullable pays_alpha2 cannot be null');
        }
        $this->container['pays_alpha2'] = $pays_alpha2;

        return $this;
    }

    /**
     * Gets siret
     *
     * @return string|null
     */
    public function getSiret(): ?string
    {
        return $this->container['siret'];
    }

    /**
     * Sets siret
     *
     * @param string|null $siret siret
     *
     * @return $this
     */
    public function setSiret(?string $siret): static
    {
        if (is_null($siret)) {
            throw new InvalidArgumentException('non-nullable siret cannot be null');
        }
        $this->container['siret'] = $siret;

        return $this;
    }

    /**
     * Gets num_tva_intra
     *
     * @return string|null
     */
    public function getNumTvaIntra(): ?string
    {
        return $this->container['num_tva_intra'];
    }

    /**
     * Sets num_tva_intra
     *
     * @param string|null $num_tva_intra num_tva_intra
     *
     * @return $this
     */
    public function setNumTvaIntra(?string $num_tva_intra): static
    {
        if (is_null($num_tva_intra)) {
            throw new InvalidArgumentException('non-nullable num_tva_intra cannot be null');
        }
        $this->container['num_tva_intra'] = $num_tva_intra;

        return $this;
    }

    /**
     * Gets reference_acheteur
     *
     * @return string|null
     */
    public function getReferenceAcheteur(): ?string
    {
        return $this->container['reference_acheteur'];
    }

    /**
     * Sets reference_acheteur
     *
     * @param string|null $reference_acheteur reference_acheteur
     *
     * @return $this
     */
    public function setReferenceAcheteur(?string $reference_acheteur): static
    {
        if (is_null($reference_acheteur)) {
            throw new InvalidArgumentException('non-nullable reference_acheteur cannot be null');
        }
        $this->container['reference_acheteur'] = $reference_acheteur;

        return $this;
    }

    /**
     * Gets remarque
     *
     * @return string|null
     */
    public function getRemarque(): ?string
    {
        return $this->container['remarque'];
    }

    /**
     * Sets remarque
     *
     * @param string|null $remarque remarque
     *
     * @return $this
     */
    public function setRemarque(?string $remarque): static
    {
        if (is_null($remarque)) {
            throw new InvalidArgumentException('non-nullable remarque cannot be null');
        }
        $this->container['remarque'] = $remarque;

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
            throw new InvalidArgumentException('non-nullable montant_total_ht cannot be null');
        }
        $this->container['montant_total_ht'] = $montant_total_ht;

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
            throw new InvalidArgumentException('non-nullable montant_total_ttc cannot be null');
        }
        $this->container['montant_total_ttc'] = $montant_total_ttc;

        return $this;
    }

    /**
     * Gets montant_paiements
     *
     * @return float|null
     */
    public function getMontantPaiements(): ?float
    {
        return $this->container['montant_paiements'];
    }

    /**
     * Sets montant_paiements
     *
     * @param float|null $montant_paiements Règlements encaissés de la facture, sans ses factures liées.
     *
     * @return $this
     */
    public function setMontantPaiements(?float $montant_paiements): static
    {
        if (is_null($montant_paiements)) {
            throw new InvalidArgumentException('non-nullable montant_paiements cannot be null');
        }
        $this->container['montant_paiements'] = $montant_paiements;

        return $this;
    }

    /**
     * Gets montant_paiements_en_attente
     *
     * @return float|null
     */
    public function getMontantPaiementsEnAttente(): ?float
    {
        return $this->container['montant_paiements_en_attente'];
    }

    /**
     * Sets montant_paiements_en_attente
     *
     * @param float|null $montant_paiements_en_attente Règlements enregistrés sans date, donc pas encore encaissés.
     *
     * @return $this
     */
    public function setMontantPaiementsEnAttente(?float $montant_paiements_en_attente): static
    {
        if (is_null($montant_paiements_en_attente)) {
            throw new InvalidArgumentException('non-nullable montant_paiements_en_attente cannot be null');
        }
        $this->container['montant_paiements_en_attente'] = $montant_paiements_en_attente;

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
     * Gets taux_tva
     *
     * @return float[]|null
     */
    public function getTauxTva(): ?array
    {
        return $this->container['taux_tva'];
    }

    /**
     * Sets taux_tva
     *
     * @param float[]|null $taux_tva Taux de TVA distincts des lignes de la facture, en ordre croissant (`[5.5, 20]`). Tableau vide quand la facture n'a pas de ligne. La V1 renvoie ce champ en chaîne séparée par des virgules (`5.50, 20.00`).
     *
     * @return $this
     */
    public function setTauxTva(?array $taux_tva): static
    {
        if (is_null($taux_tva)) {
            throw new InvalidArgumentException('non-nullable taux_tva cannot be null');
        }
        $this->container['taux_tva'] = $taux_tva;

        return $this;
    }

    /**
     * Gets type_financement
     *
     * @return string[]|null
     */
    public function getTypeFinancement(): ?array
    {
        return $this->container['type_financement'];
    }

    /**
     * Sets type_financement
     *
     * @param string[]|null $type_financement Types de financement distincts des financements liés à la facture, en ordre alphabétique. Valeurs courantes : `entreprise`, `participant`, `particulier`, `particulier_hors_bpf`, `opca`, `public`, `public_client`, `sous_traitance`, `entreprise_particulier`. Tableau vide quand la facture n'a pas de financement. La V1 renvoie ce champ en chaîne séparée par des virgules (`entreprise, opca`).
     *
     * @return $this
     */
    public function setTypeFinancement(?array $type_financement): static
    {
        if (is_null($type_financement)) {
            throw new InvalidArgumentException('non-nullable type_financement cannot be null');
        }
        $this->container['type_financement'] = $type_financement;

        return $this;
    }

    /**
     * Gets montant_total_du
     *
     * @return float|null
     */
    public function getMontantTotalDu(): ?float
    {
        return $this->container['montant_total_du'];
    }

    /**
     * Sets montant_total_du
     *
     * @param float|null $montant_total_du Total TTC de la facture et de ses factures liées.
     *
     * @return $this
     */
    public function setMontantTotalDu(?float $montant_total_du): static
    {
        if (is_null($montant_total_du)) {
            throw new InvalidArgumentException('non-nullable montant_total_du cannot be null');
        }
        $this->container['montant_total_du'] = $montant_total_du;

        return $this;
    }

    /**
     * Gets montant_total_paiements
     *
     * @return float|null
     */
    public function getMontantTotalPaiements(): ?float
    {
        return $this->container['montant_total_paiements'];
    }

    /**
     * Sets montant_total_paiements
     *
     * @param float|null $montant_total_paiements Règlements encaissés de la facture et de ses factures liées.
     *
     * @return $this
     */
    public function setMontantTotalPaiements(?float $montant_total_paiements): static
    {
        if (is_null($montant_total_paiements)) {
            throw new InvalidArgumentException('non-nullable montant_total_paiements cannot be null');
        }
        $this->container['montant_total_paiements'] = $montant_total_paiements;

        return $this;
    }

    /**
     * Gets montant_total_paiements_en_attente
     *
     * @return float|null
     */
    public function getMontantTotalPaiementsEnAttente(): ?float
    {
        return $this->container['montant_total_paiements_en_attente'];
    }

    /**
     * Sets montant_total_paiements_en_attente
     *
     * @param float|null $montant_total_paiements_en_attente montant_total_paiements_en_attente
     *
     * @return $this
     */
    public function setMontantTotalPaiementsEnAttente(?float $montant_total_paiements_en_attente): static
    {
        if (is_null($montant_total_paiements_en_attente)) {
            throw new InvalidArgumentException('non-nullable montant_total_paiements_en_attente cannot be null');
        }
        $this->container['montant_total_paiements_en_attente'] = $montant_total_paiements_en_attente;

        return $this;
    }

    /**
     * Gets remise
     *
     * @return float|null
     */
    public function getRemise(): ?float
    {
        return $this->container['remise'];
    }

    /**
     * Sets remise
     *
     * @param float|null $remise remise
     *
     * @return $this
     */
    public function setRemise(?float $remise): static
    {
        if (is_null($remise)) {
            throw new InvalidArgumentException('non-nullable remise cannot be null');
        }
        $this->container['remise'] = $remise;

        return $this;
    }

    /**
     * Gets montant_total_tva
     *
     * @return float|null
     */
    public function getMontantTotalTva(): ?float
    {
        return $this->container['montant_total_tva'];
    }

    /**
     * Sets montant_total_tva
     *
     * @param float|null $montant_total_tva montant_total_tva
     *
     * @return $this
     */
    public function setMontantTotalTva(?float $montant_total_tva): static
    {
        if (is_null($montant_total_tva)) {
            throw new InvalidArgumentException('non-nullable montant_total_tva cannot be null');
        }
        $this->container['montant_total_tva'] = $montant_total_tva;

        return $this;
    }

    /**
     * Gets pourcentage_paiement
     *
     * @return float|null
     */
    public function getPourcentagePaiement(): ?float
    {
        return $this->container['pourcentage_paiement'];
    }

    /**
     * Sets pourcentage_paiement
     *
     * @param float|null $pourcentage_paiement Part du montant dû réglée, en pourcentage avec 2 décimales (`33.33`). Vaut `100` pour une facture réglée, et dépasse `100` en cas de trop-perçu (`120` pour 20 % payés en trop).
     *
     * @return $this
     */
    public function setPourcentagePaiement(?float $pourcentage_paiement): static
    {
        if (is_null($pourcentage_paiement)) {
            throw new InvalidArgumentException('non-nullable pourcentage_paiement cannot be null');
        }
        $this->container['pourcentage_paiement'] = $pourcentage_paiement;

        return $this;
    }

    /**
     * Gets devise
     *
     * @return string|null
     */
    public function getDevise(): ?string
    {
        return $this->container['devise'];
    }

    /**
     * Sets devise
     *
     * @param string|null $devise Code ISO 4217 de la devise du centre de la facture (`EUR`). Une facture du centre Global prend la devise du centre de sa première action de formation, et `EUR` à défaut. Tous les montants de la facture sont exprimés dans cette devise.
     *
     * @return $this
     */
    public function setDevise(?string $devise): static
    {
        if (is_null($devise)) {
            throw new InvalidArgumentException('non-nullable devise cannot be null');
        }
        $this->container['devise'] = $devise;

        return $this;
    }

    /**
     * Gets public_url
     *
     * @return string|null
     */
    public function getPublicUrl(): ?string
    {
        return $this->container['public_url'];
    }

    /**
     * Sets public_url
     *
     * @param string|null $public_url Lien de téléchargement de la facture, sans authentification : le fichier Factur-X quand la facture en a un, sinon le PDF. Ajouter `?inline=1` pour l'afficher dans le navigateur au lieu de le télécharger, et `?pdf=0` pour obtenir le document dans le format de son modèle au lieu du PDF. Vaut `null` pour une facture supprimée.
     *
     * @return $this
     */
    public function setPublicUrl(?string $public_url): static
    {
        if (is_null($public_url)) {
            array_push($this->openAPINullablesSetToNull, 'public_url');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('public_url', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['public_url'] = $public_url;

        return $this;
    }

    /**
     * Gets compte_cible
     *
     * @return string|null
     */
    public function getCompteCible(): ?string
    {
        return $this->container['compte_cible'];
    }

    /**
     * Sets compte_cible
     *
     * @param string|null $compte_cible compte_cible
     *
     * @return $this
     */
    public function setCompteCible(?string $compte_cible): static
    {
        if (is_null($compte_cible)) {
            throw new InvalidArgumentException('non-nullable compte_cible cannot be null');
        }
        $this->container['compte_cible'] = $compte_cible;

        return $this;
    }

    /**
     * Gets compte_cible_auxiliaire
     *
     * @return string|null
     */
    public function getCompteCibleAuxiliaire(): ?string
    {
        return $this->container['compte_cible_auxiliaire'];
    }

    /**
     * Sets compte_cible_auxiliaire
     *
     * @param string|null $compte_cible_auxiliaire compte_cible_auxiliaire
     *
     * @return $this
     */
    public function setCompteCibleAuxiliaire(?string $compte_cible_auxiliaire): static
    {
        if (is_null($compte_cible_auxiliaire)) {
            array_push($this->openAPINullablesSetToNull, 'compte_cible_auxiliaire');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('compte_cible_auxiliaire', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['compte_cible_auxiliaire'] = $compte_cible_auxiliaire;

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
            throw new InvalidArgumentException('non-nullable categorie_operation cannot be null');
        }
        $this->container['categorie_operation'] = $categorie_operation;

        return $this;
    }

    /**
     * Gets pays
     *
     * @return string|null
     */
    public function getPays(): ?string
    {
        return $this->container['pays'];
    }

    /**
     * Sets pays
     *
     * @param string|null $pays pays
     *
     * @return $this
     */
    public function setPays(?string $pays): static
    {
        if (is_null($pays)) {
            throw new InvalidArgumentException('non-nullable pays cannot be null');
        }
        $this->container['pays'] = $pays;

        return $this;
    }

    /**
     * Gets date_export_vente
     *
     * @return string|null
     */
    public function getDateExportVente(): ?string
    {
        return $this->container['date_export_vente'];
    }

    /**
     * Sets date_export_vente
     *
     * @param string|null $date_export_vente date_export_vente
     *
     * @return $this
     */
    public function setDateExportVente(?string $date_export_vente): static
    {
        if (is_null($date_export_vente)) {
            array_push($this->openAPINullablesSetToNull, 'date_export_vente');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_export_vente', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_export_vente'] = $date_export_vente;

        return $this;
    }

    /**
     * Gets last_export_comptable_id
     *
     * @return int|null
     */
    public function getLastExportComptableId(): ?int
    {
        return $this->container['last_export_comptable_id'];
    }

    /**
     * Sets last_export_comptable_id
     *
     * @param int|null $last_export_comptable_id Identifiant du dernier lot d'export comptable de la vente.
     *
     * @return $this
     */
    public function setLastExportComptableId(?int $last_export_comptable_id): static
    {
        if (is_null($last_export_comptable_id)) {
            array_push($this->openAPINullablesSetToNull, 'last_export_comptable_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('last_export_comptable_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['last_export_comptable_id'] = $last_export_comptable_id;

        return $this;
    }

    /**
     * Gets instruction_paiement
     *
     * @return string|null
     */
    public function getInstructionPaiement(): ?string
    {
        return $this->container['instruction_paiement'];
    }

    /**
     * Sets instruction_paiement
     *
     * @param string|null $instruction_paiement instruction_paiement
     *
     * @return $this
     */
    public function setInstructionPaiement(?string $instruction_paiement): static
    {
        if (is_null($instruction_paiement)) {
            throw new InvalidArgumentException('non-nullable instruction_paiement cannot be null');
        }
        $this->container['instruction_paiement'] = $instruction_paiement;

        return $this;
    }

    /**
     * Gets delai_jour
     *
     * @return string|null
     */
    public function getDelaiJour(): ?string
    {
        return $this->container['delai_jour'];
    }

    /**
     * Sets delai_jour
     *
     * @param string|null $delai_jour Code du délai de paiement, par exemple `reception`, `30_j`, `30_j_fdm`, `fdm_30_j`, `37_j_cdc` ou `manuel`.
     *
     * @return $this
     */
    public function setDelaiJour(?string $delai_jour): static
    {
        if (is_null($delai_jour)) {
            array_push($this->openAPINullablesSetToNull, 'delai_jour');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('delai_jour', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['delai_jour'] = $delai_jour;

        return $this;
    }

    /**
     * Gets reference_paiement
     *
     * @return string|null
     */
    public function getReferencePaiement(): ?string
    {
        return $this->container['reference_paiement'];
    }

    /**
     * Sets reference_paiement
     *
     * @param string|null $reference_paiement reference_paiement
     *
     * @return $this
     */
    public function setReferencePaiement(?string $reference_paiement): static
    {
        if (is_null($reference_paiement)) {
            throw new InvalidArgumentException('non-nullable reference_paiement cannot be null');
        }
        $this->container['reference_paiement'] = $reference_paiement;

        return $this;
    }

    /**
     * Gets date_emission
     *
     * @return \DateTime|null
     */
    public function getDateEmission(): ?\DateTime
    {
        return $this->container['date_emission'];
    }

    /**
     * Sets date_emission
     *
     * @param \DateTime|null $date_emission date_emission
     *
     * @return $this
     */
    public function setDateEmission(?\DateTime $date_emission): static
    {
        if (is_null($date_emission)) {
            array_push($this->openAPINullablesSetToNull, 'date_emission');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_emission', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_emission'] = $date_emission;

        return $this;
    }

    /**
     * Gets date_operation
     *
     * @return \DateTime|null
     */
    public function getDateOperation(): ?\DateTime
    {
        return $this->container['date_operation'];
    }

    /**
     * Sets date_operation
     *
     * @param \DateTime|null $date_operation date_operation
     *
     * @return $this
     */
    public function setDateOperation(?\DateTime $date_operation): static
    {
        if (is_null($date_operation)) {
            array_push($this->openAPINullablesSetToNull, 'date_operation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_operation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_operation'] = $date_operation;

        return $this;
    }

    /**
     * Gets date_echeance
     *
     * @return \DateTime|null
     */
    public function getDateEcheance(): ?\DateTime
    {
        return $this->container['date_echeance'];
    }

    /**
     * Sets date_echeance
     *
     * @param \DateTime|null $date_echeance date_echeance
     *
     * @return $this
     */
    public function setDateEcheance(?\DateTime $date_echeance): static
    {
        if (is_null($date_echeance)) {
            array_push($this->openAPINullablesSetToNull, 'date_echeance');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_echeance', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_echeance'] = $date_echeance;

        return $this;
    }

    /**
     * Gets date_paiement
     *
     * @return \DateTime|null
     */
    public function getDatePaiement(): ?\DateTime
    {
        return $this->container['date_paiement'];
    }

    /**
     * Sets date_paiement
     *
     * @param \DateTime|null $date_paiement date_paiement
     *
     * @return $this
     */
    public function setDatePaiement(?\DateTime $date_paiement): static
    {
        if (is_null($date_paiement)) {
            array_push($this->openAPINullablesSetToNull, 'date_paiement');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_paiement', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_paiement'] = $date_paiement;

        return $this;
    }

    /**
     * Gets date_perte
     *
     * @return \DateTime|null
     */
    public function getDatePerte(): ?\DateTime
    {
        return $this->container['date_perte'];
    }

    /**
     * Sets date_perte
     *
     * @param \DateTime|null $date_perte date_perte
     *
     * @return $this
     */
    public function setDatePerte(?\DateTime $date_perte): static
    {
        if (is_null($date_perte)) {
            array_push($this->openAPINullablesSetToNull, 'date_perte');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_perte', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_perte'] = $date_perte;

        return $this;
    }

    /**
     * Gets date_envoi
     *
     * @return \DateTime|null
     */
    public function getDateEnvoi(): ?\DateTime
    {
        return $this->container['date_envoi'];
    }

    /**
     * Sets date_envoi
     *
     * @param \DateTime|null $date_envoi date_envoi
     *
     * @return $this
     */
    public function setDateEnvoi(?\DateTime $date_envoi): static
    {
        if (is_null($date_envoi)) {
            array_push($this->openAPINullablesSetToNull, 'date_envoi');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_envoi', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_envoi'] = $date_envoi;

        return $this;
    }

    /**
     * Gets date_envoi_duplicata
     *
     * @return \DateTime|null
     */
    public function getDateEnvoiDuplicata(): ?\DateTime
    {
        return $this->container['date_envoi_duplicata'];
    }

    /**
     * Sets date_envoi_duplicata
     *
     * @param \DateTime|null $date_envoi_duplicata date_envoi_duplicata
     *
     * @return $this
     */
    public function setDateEnvoiDuplicata(?\DateTime $date_envoi_duplicata): static
    {
        if (is_null($date_envoi_duplicata)) {
            array_push($this->openAPINullablesSetToNull, 'date_envoi_duplicata');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_envoi_duplicata', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_envoi_duplicata'] = $date_envoi_duplicata;

        return $this;
    }

    /**
     * Gets id_niveau_relance
     *
     * @return int|null
     */
    public function getIdNiveauRelance(): ?int
    {
        return $this->container['id_niveau_relance'];
    }

    /**
     * Sets id_niveau_relance
     *
     * @param int|null $id_niveau_relance id_niveau_relance
     *
     * @return $this
     */
    public function setIdNiveauRelance(?int $id_niveau_relance): static
    {
        if (is_null($id_niveau_relance)) {
            throw new InvalidArgumentException('non-nullable id_niveau_relance cannot be null');
        }
        $this->container['id_niveau_relance'] = $id_niveau_relance;

        return $this;
    }

    /**
     * Gets commentaires_niveau_relance
     *
     * @return string|null
     */
    public function getCommentairesNiveauRelance(): ?string
    {
        return $this->container['commentaires_niveau_relance'];
    }

    /**
     * Sets commentaires_niveau_relance
     *
     * @param string|null $commentaires_niveau_relance commentaires_niveau_relance
     *
     * @return $this
     */
    public function setCommentairesNiveauRelance(?string $commentaires_niveau_relance): static
    {
        if (is_null($commentaires_niveau_relance)) {
            array_push($this->openAPINullablesSetToNull, 'commentaires_niveau_relance');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('commentaires_niveau_relance', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['commentaires_niveau_relance'] = $commentaires_niveau_relance;

        return $this;
    }

    /**
     * Gets date_relance_1
     *
     * @return string|null
     */
    public function getDateRelance1(): ?string
    {
        return $this->container['date_relance_1'];
    }

    /**
     * Sets date_relance_1
     *
     * @param string|null $date_relance_1 date_relance_1
     *
     * @return $this
     */
    public function setDateRelance1(?string $date_relance_1): static
    {
        if (is_null($date_relance_1)) {
            array_push($this->openAPINullablesSetToNull, 'date_relance_1');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_relance_1', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_relance_1'] = $date_relance_1;

        return $this;
    }

    /**
     * Gets date_relance_2
     *
     * @return string|null
     */
    public function getDateRelance2(): ?string
    {
        return $this->container['date_relance_2'];
    }

    /**
     * Sets date_relance_2
     *
     * @param string|null $date_relance_2 date_relance_2
     *
     * @return $this
     */
    public function setDateRelance2(?string $date_relance_2): static
    {
        if (is_null($date_relance_2)) {
            array_push($this->openAPINullablesSetToNull, 'date_relance_2');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_relance_2', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_relance_2'] = $date_relance_2;

        return $this;
    }

    /**
     * Gets date_mise_demeure
     *
     * @return string|null
     */
    public function getDateMiseDemeure(): ?string
    {
        return $this->container['date_mise_demeure'];
    }

    /**
     * Sets date_mise_demeure
     *
     * @param string|null $date_mise_demeure date_mise_demeure
     *
     * @return $this
     */
    public function setDateMiseDemeure(?string $date_mise_demeure): static
    {
        if (is_null($date_mise_demeure)) {
            array_push($this->openAPINullablesSetToNull, 'date_mise_demeure');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_mise_demeure', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_mise_demeure'] = $date_mise_demeure;

        return $this;
    }

    /**
     * Gets date_export_reglement
     *
     * @return string|null
     */
    public function getDateExportReglement(): ?string
    {
        return $this->container['date_export_reglement'];
    }

    /**
     * Sets date_export_reglement
     *
     * @param string|null $date_export_reglement date_export_reglement
     *
     * @return $this
     */
    public function setDateExportReglement(?string $date_export_reglement): static
    {
        if (is_null($date_export_reglement)) {
            array_push($this->openAPINullablesSetToNull, 'date_export_reglement');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_export_reglement', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_export_reglement'] = $date_export_reglement;

        return $this;
    }

    /**
     * Gets submitted_to_chorus_pro
     *
     * @return bool|null
     */
    public function getSubmittedToChorusPro(): ?bool
    {
        return $this->container['submitted_to_chorus_pro'];
    }

    /**
     * Sets submitted_to_chorus_pro
     *
     * @param bool|null $submitted_to_chorus_pro submitted_to_chorus_pro
     *
     * @return $this
     */
    public function setSubmittedToChorusPro(?bool $submitted_to_chorus_pro): static
    {
        if (is_null($submitted_to_chorus_pro)) {
            throw new InvalidArgumentException('non-nullable submitted_to_chorus_pro cannot be null');
        }
        $this->container['submitted_to_chorus_pro'] = $submitted_to_chorus_pro;

        return $this;
    }

    /**
     * Gets legal_scheme
     *
     * @return string|null
     */
    public function getLegalScheme(): ?string
    {
        return $this->container['legal_scheme'];
    }

    /**
     * Sets legal_scheme
     *
     * @param string|null $legal_scheme legal_scheme
     *
     * @return $this
     */
    public function setLegalScheme(?string $legal_scheme): static
    {
        if (is_null($legal_scheme)) {
            array_push($this->openAPINullablesSetToNull, 'legal_scheme');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('legal_scheme', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['legal_scheme'] = $legal_scheme;

        return $this;
    }

    /**
     * Gets legal_identifier
     *
     * @return string|null
     */
    public function getLegalIdentifier(): ?string
    {
        return $this->container['legal_identifier'];
    }

    /**
     * Sets legal_identifier
     *
     * @param string|null $legal_identifier legal_identifier
     *
     * @return $this
     */
    public function setLegalIdentifier(?string $legal_identifier): static
    {
        if (is_null($legal_identifier)) {
            array_push($this->openAPINullablesSetToNull, 'legal_identifier');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('legal_identifier', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['legal_identifier'] = $legal_identifier;

        return $this;
    }

    /**
     * Gets peppol_scheme
     *
     * @return string|null
     */
    public function getPeppolScheme(): ?string
    {
        return $this->container['peppol_scheme'];
    }

    /**
     * Sets peppol_scheme
     *
     * @param string|null $peppol_scheme peppol_scheme
     *
     * @return $this
     */
    public function setPeppolScheme(?string $peppol_scheme): static
    {
        if (is_null($peppol_scheme)) {
            array_push($this->openAPINullablesSetToNull, 'peppol_scheme');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('peppol_scheme', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['peppol_scheme'] = $peppol_scheme;

        return $this;
    }

    /**
     * Gets peppol_identifier
     *
     * @return string|null
     */
    public function getPeppolIdentifier(): ?string
    {
        return $this->container['peppol_identifier'];
    }

    /**
     * Sets peppol_identifier
     *
     * @param string|null $peppol_identifier peppol_identifier
     *
     * @return $this
     */
    public function setPeppolIdentifier(?string $peppol_identifier): static
    {
        if (is_null($peppol_identifier)) {
            array_push($this->openAPINullablesSetToNull, 'peppol_identifier');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('peppol_identifier', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['peppol_identifier'] = $peppol_identifier;

        return $this;
    }

    /**
     * Gets e_invoice_provider_id
     *
     * @return int|null
     */
    public function getEInvoiceProviderId(): ?int
    {
        return $this->container['e_invoice_provider_id'];
    }

    /**
     * Sets e_invoice_provider_id
     *
     * @param int|null $e_invoice_provider_id e_invoice_provider_id
     *
     * @return $this
     */
    public function setEInvoiceProviderId(?int $e_invoice_provider_id): static
    {
        if (is_null($e_invoice_provider_id)) {
            array_push($this->openAPINullablesSetToNull, 'e_invoice_provider_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_invoice_provider_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_invoice_provider_id'] = $e_invoice_provider_id;

        return $this;
    }

    /**
     * Gets e_invoice_external_id
     *
     * @return string|null
     */
    public function getEInvoiceExternalId(): ?string
    {
        return $this->container['e_invoice_external_id'];
    }

    /**
     * Sets e_invoice_external_id
     *
     * @param string|null $e_invoice_external_id e_invoice_external_id
     *
     * @return $this
     */
    public function setEInvoiceExternalId(?string $e_invoice_external_id): static
    {
        if (is_null($e_invoice_external_id)) {
            array_push($this->openAPINullablesSetToNull, 'e_invoice_external_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_invoice_external_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_invoice_external_id'] = $e_invoice_external_id;

        return $this;
    }

    /**
     * Gets e_invoice_status
     *
     * @return string|null
     */
    public function getEInvoiceStatus(): ?string
    {
        return $this->container['e_invoice_status'];
    }

    /**
     * Sets e_invoice_status
     *
     * @param string|null $e_invoice_status e_invoice_status
     *
     * @return $this
     */
    public function setEInvoiceStatus(?string $e_invoice_status): static
    {
        if (is_null($e_invoice_status)) {
            array_push($this->openAPINullablesSetToNull, 'e_invoice_status');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_invoice_status', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_invoice_status'] = $e_invoice_status;

        return $this;
    }

    /**
     * Gets e_invoice_external_status
     *
     * @return string|null
     */
    public function getEInvoiceExternalStatus(): ?string
    {
        return $this->container['e_invoice_external_status'];
    }

    /**
     * Sets e_invoice_external_status
     *
     * @param string|null $e_invoice_external_status e_invoice_external_status
     *
     * @return $this
     */
    public function setEInvoiceExternalStatus(?string $e_invoice_external_status): static
    {
        if (is_null($e_invoice_external_status)) {
            array_push($this->openAPINullablesSetToNull, 'e_invoice_external_status');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_invoice_external_status', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_invoice_external_status'] = $e_invoice_external_status;

        return $this;
    }

    /**
     * Gets e_invoice_error_reason
     *
     * @return string|null
     */
    public function getEInvoiceErrorReason(): ?string
    {
        return $this->container['e_invoice_error_reason'];
    }

    /**
     * Sets e_invoice_error_reason
     *
     * @param string|null $e_invoice_error_reason Motif de rejet de la facture électronique, `null` sans rejet. Valeurs possibles : `legal_information_missing`, `incorrect_recipient`, `einvoicing_address_incorrect`, `unknown_transaction`, `po_reference_incorrect_or_missing`, `contract_reference_missing`, `vat_rate_incorrect`, `total_amount_incorrect`, `calculation_error`, `duplicate_invoice`, `double_invoicing`, `contract_terminated`, `unknown_issuer`, `finance_terms_incorrect`, `prices_incorrect`, `siret_incorrect_or_missing`, `routing_code_incorrect`, `reference_incorrect`, `quantity_incorrect`, `item_incorrect`, `item_quality_insufficient`, `delivery_issue`, `payment_terms_incorrect`, `other`, `unit_price_incorrect`, `discount_incorrect`, `bank_details_incorrect`, `missing_documents`, `validation_failure`, `invalid_signature`, `routing_failure`, `duplicated_invoice`, `sending_failure`, `b2g_checks_failure`, `attachment_reference_error`, `attachment_association_error`, `empty_file`, `invalid_file_type`, `syntax_error`, `attachment_size_exceeded`, `invalid_attachment_name`, `empty_attachment`, `invalid_attachment_extension`, `file_size_exceeded`, `antivirus_failure`, `transmission_unconfirmed`.
     *
     * @return $this
     */
    public function setEInvoiceErrorReason(?string $e_invoice_error_reason): static
    {
        if (is_null($e_invoice_error_reason)) {
            array_push($this->openAPINullablesSetToNull, 'e_invoice_error_reason');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_invoice_error_reason', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_invoice_error_reason'] = $e_invoice_error_reason;

        return $this;
    }

    /**
     * Gets e_invoice_external_error_reason
     *
     * @return string|null
     */
    public function getEInvoiceExternalErrorReason(): ?string
    {
        return $this->container['e_invoice_external_error_reason'];
    }

    /**
     * Sets e_invoice_external_error_reason
     *
     * @param string|null $e_invoice_external_error_reason Message de rejet renvoyé par la plateforme agréée quand la facture électronique est rejetée.
     *
     * @return $this
     */
    public function setEInvoiceExternalErrorReason(?string $e_invoice_external_error_reason): static
    {
        if (is_null($e_invoice_external_error_reason)) {
            array_push($this->openAPINullablesSetToNull, 'e_invoice_external_error_reason');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_invoice_external_error_reason', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_invoice_external_error_reason'] = $e_invoice_external_error_reason;

        return $this;
    }

    /**
     * Gets e_reporting_flow
     *
     * @return string|null
     */
    public function getEReportingFlow(): ?string
    {
        return $this->container['e_reporting_flow'];
    }

    /**
     * Sets e_reporting_flow
     *
     * @param string|null $e_reporting_flow e_reporting_flow
     *
     * @return $this
     */
    public function setEReportingFlow(?string $e_reporting_flow): static
    {
        if (is_null($e_reporting_flow)) {
            array_push($this->openAPINullablesSetToNull, 'e_reporting_flow');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_reporting_flow', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_reporting_flow'] = $e_reporting_flow;

        return $this;
    }

    /**
     * Gets e_reporting_last_declared_flow
     *
     * @return string|null
     */
    public function getEReportingLastDeclaredFlow(): ?string
    {
        return $this->container['e_reporting_last_declared_flow'];
    }

    /**
     * Sets e_reporting_last_declared_flow
     *
     * @param string|null $e_reporting_last_declared_flow e_reporting_last_declared_flow
     *
     * @return $this
     */
    public function setEReportingLastDeclaredFlow(?string $e_reporting_last_declared_flow): static
    {
        if (is_null($e_reporting_last_declared_flow)) {
            array_push($this->openAPINullablesSetToNull, 'e_reporting_last_declared_flow');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_reporting_last_declared_flow', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_reporting_last_declared_flow'] = $e_reporting_last_declared_flow;

        return $this;
    }

    /**
     * Gets e_reporting_status
     *
     * @return string|null
     */
    public function getEReportingStatus(): ?string
    {
        return $this->container['e_reporting_status'];
    }

    /**
     * Sets e_reporting_status
     *
     * @param string|null $e_reporting_status e_reporting_status
     *
     * @return $this
     */
    public function setEReportingStatus(?string $e_reporting_status): static
    {
        if (is_null($e_reporting_status)) {
            array_push($this->openAPINullablesSetToNull, 'e_reporting_status');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_reporting_status', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_reporting_status'] = $e_reporting_status;

        return $this;
    }

    /**
     * Gets e_reporting_error_reason
     *
     * @return string|null
     */
    public function getEReportingErrorReason(): ?string
    {
        return $this->container['e_reporting_error_reason'];
    }

    /**
     * Sets e_reporting_error_reason
     *
     * @param string|null $e_reporting_error_reason Motif de refus de la déclaration e-reporting, `null` sans refus. Valeurs possibles : `payment_date_in_future`, `payment_date_before_invoice_date`, `invoice_date_in_future`, `transaction_date_in_future`.
     *
     * @return $this
     */
    public function setEReportingErrorReason(?string $e_reporting_error_reason): static
    {
        if (is_null($e_reporting_error_reason)) {
            array_push($this->openAPINullablesSetToNull, 'e_reporting_error_reason');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('e_reporting_error_reason', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['e_reporting_error_reason'] = $e_reporting_error_reason;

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
            throw new InvalidArgumentException('non-nullable id_add cannot be null');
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
            throw new InvalidArgumentException('non-nullable id_edit cannot be null');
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
     * Gets entreprise
     *
     * @return \Dbout\DendreoSdk\Model\Entreprise|null
     */
    public function getEntreprise(): ?\Dbout\DendreoSdk\Model\Entreprise
    {
        return $this->container['entreprise'];
    }

    /**
     * Sets entreprise
     *
     * @param \Dbout\DendreoSdk\Model\Entreprise|null $entreprise Présent uniquement avec `include=entreprise`. `null` quand la facture n'est pas adressée à une entreprise.
     *
     * @return $this
     */
    public function setEntreprise(?\Dbout\DendreoSdk\Model\Entreprise $entreprise): static
    {
        if (is_null($entreprise)) {
            array_push($this->openAPINullablesSetToNull, 'entreprise');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('entreprise', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['entreprise'] = $entreprise;

        return $this;
    }

    /**
     * Gets participant
     *
     * @return \Dbout\DendreoSdk\Model\Participant|null
     */
    public function getParticipant(): ?\Dbout\DendreoSdk\Model\Participant
    {
        return $this->container['participant'];
    }

    /**
     * Sets participant
     *
     * @param \Dbout\DendreoSdk\Model\Participant|null $participant Présent uniquement avec `include=participant`. `null` quand la facture n'est pas adressée à un participant.
     *
     * @return $this
     */
    public function setParticipant(?\Dbout\DendreoSdk\Model\Participant $participant): static
    {
        if (is_null($participant)) {
            array_push($this->openAPINullablesSetToNull, 'participant');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('participant', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['participant'] = $participant;

        return $this;
    }

    /**
     * Gets financeur
     *
     * @return \Dbout\DendreoSdk\Model\Financeur|null
     */
    public function getFinanceur(): ?\Dbout\DendreoSdk\Model\Financeur
    {
        return $this->container['financeur'];
    }

    /**
     * Sets financeur
     *
     * @param \Dbout\DendreoSdk\Model\Financeur|null $financeur Présent uniquement avec `include=financeur`. `null` quand la facture n'est pas adressée à un financeur.
     *
     * @return $this
     */
    public function setFinanceur(?\Dbout\DendreoSdk\Model\Financeur $financeur): static
    {
        if (is_null($financeur)) {
            array_push($this->openAPINullablesSetToNull, 'financeur');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('financeur', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['financeur'] = $financeur;

        return $this;
    }

    /**
     * Gets centre_de_formation
     *
     * @return \Dbout\DendreoSdk\Model\CentresDeFormation|null
     */
    public function getCentreDeFormation(): ?\Dbout\DendreoSdk\Model\CentresDeFormation
    {
        return $this->container['centre_de_formation'];
    }

    /**
     * Sets centre_de_formation
     *
     * @param \Dbout\DendreoSdk\Model\CentresDeFormation|null $centre_de_formation Présent uniquement avec `include=centre_de_formation`. `null` pour une facture du centre Global.
     *
     * @return $this
     */
    public function setCentreDeFormation(?\Dbout\DendreoSdk\Model\CentresDeFormation $centre_de_formation): static
    {
        if (is_null($centre_de_formation)) {
            array_push($this->openAPINullablesSetToNull, 'centre_de_formation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('centre_de_formation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['centre_de_formation'] = $centre_de_formation;

        return $this;
    }

    /**
     * Gets facture_origine
     *
     * @return \Dbout\DendreoSdk\Model\Facture|null
     */
    public function getFactureOrigine(): ?\Dbout\DendreoSdk\Model\Facture
    {
        return $this->container['facture_origine'];
    }

    /**
     * Sets facture_origine
     *
     * @param \Dbout\DendreoSdk\Model\Facture|null $facture_origine Présent uniquement avec `include=facture_origine`. Facture annulée par l'avoir, sans ses propres includes. `null` pour une facture.
     *
     * @return $this
     */
    public function setFactureOrigine(?\Dbout\DendreoSdk\Model\Facture $facture_origine): static
    {
        if (is_null($facture_origine)) {
            array_push($this->openAPINullablesSetToNull, 'facture_origine');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('facture_origine', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['facture_origine'] = $facture_origine;

        return $this;
    }

    /**
     * Gets details
     *
     * @return \Dbout\DendreoSdk\Model\FactureDesc[]|null
     */
    public function getDetails(): ?array
    {
        return $this->container['details'];
    }

    /**
     * Sets details
     *
     * @param \Dbout\DendreoSdk\Model\FactureDesc[]|null $details Présent uniquement avec `include=details`. Lignes de la facture. Tableau vide quand elle n'en a pas.
     *
     * @return $this
     */
    public function setDetails(?array $details): static
    {
        if (is_null($details)) {
            throw new InvalidArgumentException('non-nullable details cannot be null');
        }
        $this->container['details'] = $details;

        return $this;
    }

    /**
     * Gets reglements
     *
     * @return \Dbout\DendreoSdk\Model\Payment[]|null
     */
    public function getReglements(): ?array
    {
        return $this->container['reglements'];
    }

    /**
     * Sets reglements
     *
     * @param \Dbout\DendreoSdk\Model\Payment[]|null $reglements Présent uniquement avec `include=reglements`. Règlements de la facture. Tableau vide quand elle n'en a pas, ou quand elle est supprimée.
     *
     * @return $this
     */
    public function setReglements(?array $reglements): static
    {
        if (is_null($reglements)) {
            throw new InvalidArgumentException('non-nullable reglements cannot be null');
        }
        $this->container['reglements'] = $reglements;

        return $this;
    }

    /**
     * Gets financements
     *
     * @return \Dbout\DendreoSdk\Model\Financement[]|null
     */
    public function getFinancements(): ?array
    {
        return $this->container['financements'];
    }

    /**
     * Sets financements
     *
     * @param \Dbout\DendreoSdk\Model\Financement[]|null $financements Présent uniquement avec `include=financements`. Financements liés à la facture, avec des totaux facturé et payé qui portent sur toutes les factures du financement. Tableau vide quand elle n'en a pas.
     *
     * @return $this
     */
    public function setFinancements(?array $financements): static
    {
        if (is_null($financements)) {
            throw new InvalidArgumentException('non-nullable financements cannot be null');
        }
        $this->container['financements'] = $financements;

        return $this;
    }

    /**
     * Gets factur_x_generable
     *
     * @return bool|null
     */
    public function getFacturXGenerable(): ?bool
    {
        return $this->container['factur_x_generable'];
    }

    /**
     * Sets factur_x_generable
     *
     * @param bool|null $factur_x_generable Présent uniquement si l'option Factur-X est activée sur le centre de la facture. `true` quand la version Factur-X de la facture peut être générée.
     *
     * @return $this
     */
    public function setFacturXGenerable(?bool $factur_x_generable): static
    {
        if (is_null($factur_x_generable)) {
            array_push($this->openAPINullablesSetToNull, 'factur_x_generable');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('factur_x_generable', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['factur_x_generable'] = $factur_x_generable;

        return $this;
    }

    /**
     * Gets factur_x_pdf_generation_error_messages
     *
     * @return string[]|null
     */
    public function getFacturXPdfGenerationErrorMessages(): ?array
    {
        return $this->container['factur_x_pdf_generation_error_messages'];
    }

    /**
     * Sets factur_x_pdf_generation_error_messages
     *
     * @param string[]|null $factur_x_pdf_generation_error_messages Présent uniquement si l'option Factur-X est activée sur le centre de la facture et que sa génération Factur-X n'est pas possible. Codes des champs à renseigner pour pouvoir générer la version Factur-X, par exemple `destinataire.adresse` ou `destinataire.code_postal`, et non des messages. Un code `config.*` vise la configuration du centre et non un champ du destinataire.
     *
     * @return $this
     */
    public function setFacturXPdfGenerationErrorMessages(?array $factur_x_pdf_generation_error_messages): static
    {
        if (is_null($factur_x_pdf_generation_error_messages)) {
            throw new InvalidArgumentException('non-nullable factur_x_pdf_generation_error_messages cannot be null');
        }
        $this->container['factur_x_pdf_generation_error_messages'] = $factur_x_pdf_generation_error_messages;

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


