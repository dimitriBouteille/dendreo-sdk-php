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
 * ModulesStoreRequest Class Doc Comment
 *
 * Generated from the Dendreo OpenAPI specification, do not edit manually.
 *
 * @package  Dbout\DendreoSdk
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class ModulesStoreRequest implements ModelInterface, ArrayAccess, JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static string $openAPIModelName = 'ModulesStoreRequest';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var array<string, string>
      */
    protected static array $openAPITypes = [
        'intitule' => 'string',
        'intitule_court' => 'string',
        'numero_complet' => 'string',
        'numero_comptable' => 'string',
        'slug' => 'string',
        'id_salle_de_formation' => 'int',
        'catalogue_limited_visibility' => 'bool',
        'formation_prioritaire' => 'bool',
        'mention_a_partir_de' => 'bool',
        'include_in_bpf' => 'bool',
        'cache_note_moyenne' => 'bool',
        'cache_taux_reussite' => 'bool',
        'id_externe' => 'string',
        'id_categorie_module' => 'int',
        'categorie_module_intitule' => 'string',
        'id_categorie_produit' => 'int',
        'mode_organisation' => 'string',
        'lms_custom_url' => 'string',
        'objectif_par_defaut' => 'string',
        'nouveaute' => 'bool',
        'catalogue' => 'bool',
        'eligible_cpf' => 'bool',
        'color' => 'string',
        'color_adf_par_defaut' => 'string',
        'id_responsable' => 'int',
        'duree_de_validite' => 'int',
        'description_meta' => 'string',
        'commentaires_devis' => 'string',
        'infos_adf' => 'string',
        'duree_heures' => 'float',
        'import_jours' => 'float',
        'import_creneaux' => 'string',
        'import_duree' => 'float',
        'interval_duree' => 'float',
        'interval_offset' => 'int',
        'duree_plage_jours' => 'int',
        'nb_participants_min' => 'int',
        'nb_participants' => 'int',
        'prix' => 'float',
        'prix_intra' => 'float',
        'prix_inter_category_1' => 'float',
        'prix_intra_category_1' => 'float',
        'prix_achat' => 'float',
        'prix_edof' => 'float',
        'hors_formation_dates' => 'bool',
        'hors_formation_prix_par_jour' => 'bool',
        'langue' => 'string',
        'type_parcours_id' => 'string',
        'niveau_entree_id' => 'string',
        'objectif_general_id' => 'string',
        'frais_certif_inclus' => 'bool',
        'frais_anpec' => 'float',
        'detail_frais_anpec' => 'string',
        'satisfaction_evaluable' => 'bool',
        'evaluation_evaluable' => 'bool',
        'moyenne_satisfaction_init' => 'int',
        'ponderation_satisfaction_init' => 'int',
        'date_satisfaction_init' => 'string',
        'taux_reussite_evaluation_init' => 'int',
        'ponderation_evaluation_init' => 'int',
        'date_evaluation_init' => 'string',
        'stripe_catalogue_public_payment_strategy_particulier' => 'string',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'string',
        'paiement_acompte_cp' => 'float',
        'id_formateur' => 'int',
        'id_externe_formateur' => 'string',
        'id_entreprise_formateur' => 'int',
        'formateurs' => 'string',
        'formateurs_ids_externes' => 'string',
        'competences_ids' => 'string',
        'competences_list' => 'string',
        'competences_requises_ids' => 'string',
        'competences_requises' => 'string',
        'certification_code' => 'string',
        'blocs_competences' => 'string',
        'blocs_competences_modifiables' => 'bool',
        'formacode' => 'string',
        'id_specialite' => 'string',
        'specialite_code' => 'string',
        'codes_modalites_admission' => 'string',
        'concerned_by_passeport_prevention' => 'bool',
        'type_document_delivre' => 'string',
        'type_jdr' => 'string',
        'nom_jdr' => 'string',
        'mode_obtention_jdr' => 'string',
        'competence_rome_codes' => 'string[]',
        'eligible_dpc' => 'bool',
        'orientations_dpc' => 'string',
        'num_programme_dpc' => 'string',
        'points_forts' => 'string',
        'id_centre_de_formation' => 'string',
        'modules_inclues_ids' => 'string',
        'modules_inclues_ids_externes' => 'string',
        'description' => 'string',
        'objectif' => 'string',
        'modalites_pedagogiques' => 'string',
        'type_reconnaissance' => 'string',
        'indicateurs_resultat' => 'string',
        'moyens_supports_pedagogiques' => 'string',
        'public_vise' => 'string',
        'pre_requis' => 'string',
        'infos_admission' => 'string',
        'modalites_devaluation' => 'string',
        'accessibilite' => 'string',
        'profil_formateurs' => 'string',
        'stripe_catalogue_public_module_help_text_particulier' => 'string',
        'stripe_catalogue_public_module_help_text_entreprise' => 'string'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var array<string, string|null>
      */
    protected static array $openAPIFormats = [
        'intitule' => null,
        'intitule_court' => null,
        'numero_complet' => null,
        'numero_comptable' => null,
        'slug' => null,
        'id_salle_de_formation' => null,
        'catalogue_limited_visibility' => null,
        'formation_prioritaire' => null,
        'mention_a_partir_de' => null,
        'include_in_bpf' => null,
        'cache_note_moyenne' => null,
        'cache_taux_reussite' => null,
        'id_externe' => null,
        'id_categorie_module' => null,
        'categorie_module_intitule' => null,
        'id_categorie_produit' => null,
        'mode_organisation' => null,
        'lms_custom_url' => null,
        'objectif_par_defaut' => null,
        'nouveaute' => null,
        'catalogue' => null,
        'eligible_cpf' => null,
        'color' => null,
        'color_adf_par_defaut' => null,
        'id_responsable' => null,
        'duree_de_validite' => null,
        'description_meta' => null,
        'commentaires_devis' => null,
        'infos_adf' => null,
        'duree_heures' => null,
        'import_jours' => null,
        'import_creneaux' => null,
        'import_duree' => null,
        'interval_duree' => null,
        'interval_offset' => null,
        'duree_plage_jours' => null,
        'nb_participants_min' => null,
        'nb_participants' => null,
        'prix' => null,
        'prix_intra' => null,
        'prix_inter_category_1' => null,
        'prix_intra_category_1' => null,
        'prix_achat' => null,
        'prix_edof' => null,
        'hors_formation_dates' => null,
        'hors_formation_prix_par_jour' => null,
        'langue' => null,
        'type_parcours_id' => null,
        'niveau_entree_id' => null,
        'objectif_general_id' => null,
        'frais_certif_inclus' => null,
        'frais_anpec' => null,
        'detail_frais_anpec' => null,
        'satisfaction_evaluable' => null,
        'evaluation_evaluable' => null,
        'moyenne_satisfaction_init' => null,
        'ponderation_satisfaction_init' => null,
        'date_satisfaction_init' => null,
        'taux_reussite_evaluation_init' => null,
        'ponderation_evaluation_init' => null,
        'date_evaluation_init' => null,
        'stripe_catalogue_public_payment_strategy_particulier' => null,
        'stripe_catalogue_public_payment_strategy_entreprise' => null,
        'paiement_acompte_cp' => null,
        'id_formateur' => null,
        'id_externe_formateur' => null,
        'id_entreprise_formateur' => null,
        'formateurs' => null,
        'formateurs_ids_externes' => null,
        'competences_ids' => null,
        'competences_list' => null,
        'competences_requises_ids' => null,
        'competences_requises' => null,
        'certification_code' => null,
        'blocs_competences' => null,
        'blocs_competences_modifiables' => null,
        'formacode' => null,
        'id_specialite' => null,
        'specialite_code' => null,
        'codes_modalites_admission' => null,
        'concerned_by_passeport_prevention' => null,
        'type_document_delivre' => null,
        'type_jdr' => null,
        'nom_jdr' => null,
        'mode_obtention_jdr' => null,
        'competence_rome_codes' => null,
        'eligible_dpc' => null,
        'orientations_dpc' => null,
        'num_programme_dpc' => null,
        'points_forts' => null,
        'id_centre_de_formation' => null,
        'modules_inclues_ids' => null,
        'modules_inclues_ids_externes' => null,
        'description' => null,
        'objectif' => null,
        'modalites_pedagogiques' => null,
        'type_reconnaissance' => null,
        'indicateurs_resultat' => null,
        'moyens_supports_pedagogiques' => null,
        'public_vise' => null,
        'pre_requis' => null,
        'infos_admission' => null,
        'modalites_devaluation' => null,
        'accessibilite' => null,
        'profil_formateurs' => null,
        'stripe_catalogue_public_module_help_text_particulier' => null,
        'stripe_catalogue_public_module_help_text_entreprise' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var array<string, bool>
      */
    protected static array $openAPINullables = [
        'intitule' => false,
        'intitule_court' => true,
        'numero_complet' => true,
        'numero_comptable' => true,
        'slug' => true,
        'id_salle_de_formation' => true,
        'catalogue_limited_visibility' => true,
        'formation_prioritaire' => true,
        'mention_a_partir_de' => true,
        'include_in_bpf' => true,
        'cache_note_moyenne' => true,
        'cache_taux_reussite' => true,
        'id_externe' => true,
        'id_categorie_module' => true,
        'categorie_module_intitule' => true,
        'id_categorie_produit' => true,
        'mode_organisation' => true,
        'lms_custom_url' => true,
        'objectif_par_defaut' => true,
        'nouveaute' => true,
        'catalogue' => true,
        'eligible_cpf' => true,
        'color' => true,
        'color_adf_par_defaut' => true,
        'id_responsable' => true,
        'duree_de_validite' => true,
        'description_meta' => true,
        'commentaires_devis' => true,
        'infos_adf' => true,
        'duree_heures' => true,
        'import_jours' => true,
        'import_creneaux' => true,
        'import_duree' => true,
        'interval_duree' => true,
        'interval_offset' => true,
        'duree_plage_jours' => true,
        'nb_participants_min' => true,
        'nb_participants' => true,
        'prix' => true,
        'prix_intra' => true,
        'prix_inter_category_1' => true,
        'prix_intra_category_1' => true,
        'prix_achat' => true,
        'prix_edof' => true,
        'hors_formation_dates' => true,
        'hors_formation_prix_par_jour' => true,
        'langue' => true,
        'type_parcours_id' => true,
        'niveau_entree_id' => true,
        'objectif_general_id' => true,
        'frais_certif_inclus' => true,
        'frais_anpec' => true,
        'detail_frais_anpec' => true,
        'satisfaction_evaluable' => true,
        'evaluation_evaluable' => true,
        'moyenne_satisfaction_init' => true,
        'ponderation_satisfaction_init' => true,
        'date_satisfaction_init' => true,
        'taux_reussite_evaluation_init' => true,
        'ponderation_evaluation_init' => true,
        'date_evaluation_init' => true,
        'stripe_catalogue_public_payment_strategy_particulier' => true,
        'stripe_catalogue_public_payment_strategy_entreprise' => true,
        'paiement_acompte_cp' => true,
        'id_formateur' => true,
        'id_externe_formateur' => true,
        'id_entreprise_formateur' => true,
        'formateurs' => true,
        'formateurs_ids_externes' => true,
        'competences_ids' => true,
        'competences_list' => true,
        'competences_requises_ids' => true,
        'competences_requises' => true,
        'certification_code' => true,
        'blocs_competences' => true,
        'blocs_competences_modifiables' => true,
        'formacode' => true,
        'id_specialite' => true,
        'specialite_code' => true,
        'codes_modalites_admission' => true,
        'concerned_by_passeport_prevention' => true,
        'type_document_delivre' => true,
        'type_jdr' => true,
        'nom_jdr' => true,
        'mode_obtention_jdr' => true,
        'competence_rome_codes' => false,
        'eligible_dpc' => true,
        'orientations_dpc' => true,
        'num_programme_dpc' => true,
        'points_forts' => true,
        'id_centre_de_formation' => true,
        'modules_inclues_ids' => true,
        'modules_inclues_ids_externes' => true,
        'description' => true,
        'objectif' => true,
        'modalites_pedagogiques' => true,
        'type_reconnaissance' => true,
        'indicateurs_resultat' => true,
        'moyens_supports_pedagogiques' => true,
        'public_vise' => true,
        'pre_requis' => true,
        'infos_admission' => true,
        'modalites_devaluation' => true,
        'accessibilite' => true,
        'profil_formateurs' => true,
        'stripe_catalogue_public_module_help_text_particulier' => true,
        'stripe_catalogue_public_module_help_text_entreprise' => true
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
        'intitule' => 'intitule',
        'intitule_court' => 'intitule_court',
        'numero_complet' => 'numero_complet',
        'numero_comptable' => 'numero_comptable',
        'slug' => 'slug',
        'id_salle_de_formation' => 'id_salle_de_formation',
        'catalogue_limited_visibility' => 'catalogue_limited_visibility',
        'formation_prioritaire' => 'formation_prioritaire',
        'mention_a_partir_de' => 'mention_a_partir_de',
        'include_in_bpf' => 'include_in_bpf',
        'cache_note_moyenne' => 'cache_note_moyenne',
        'cache_taux_reussite' => 'cache_taux_reussite',
        'id_externe' => 'id_externe',
        'id_categorie_module' => 'id_categorie_module',
        'categorie_module_intitule' => 'categorie_module_intitule',
        'id_categorie_produit' => 'id_categorie_produit',
        'mode_organisation' => 'mode_organisation',
        'lms_custom_url' => 'lms_custom_url',
        'objectif_par_defaut' => 'objectif_par_defaut',
        'nouveaute' => 'nouveaute',
        'catalogue' => 'catalogue',
        'eligible_cpf' => 'eligible_cpf',
        'color' => 'color',
        'color_adf_par_defaut' => 'color_adf_par_defaut',
        'id_responsable' => 'id_responsable',
        'duree_de_validite' => 'duree_de_validite',
        'description_meta' => 'description_meta',
        'commentaires_devis' => 'commentaires_devis',
        'infos_adf' => 'infos_adf',
        'duree_heures' => 'duree_heures',
        'import_jours' => 'import_jours',
        'import_creneaux' => 'import_creneaux',
        'import_duree' => 'import_duree',
        'interval_duree' => 'interval_duree',
        'interval_offset' => 'interval_offset',
        'duree_plage_jours' => 'duree_plage_jours',
        'nb_participants_min' => 'nb_participants_min',
        'nb_participants' => 'nb_participants',
        'prix' => 'prix',
        'prix_intra' => 'prix_intra',
        'prix_inter_category_1' => 'prix_inter_category_1',
        'prix_intra_category_1' => 'prix_intra_category_1',
        'prix_achat' => 'prix_achat',
        'prix_edof' => 'prix_edof',
        'hors_formation_dates' => 'hors_formation_dates',
        'hors_formation_prix_par_jour' => 'hors_formation_prix_par_jour',
        'langue' => 'langue',
        'type_parcours_id' => 'type_parcours_id',
        'niveau_entree_id' => 'niveau_entree_id',
        'objectif_general_id' => 'objectif_general_id',
        'frais_certif_inclus' => 'frais_certif_inclus',
        'frais_anpec' => 'frais_anpec',
        'detail_frais_anpec' => 'detail_frais_anpec',
        'satisfaction_evaluable' => 'satisfaction_evaluable',
        'evaluation_evaluable' => 'evaluation_evaluable',
        'moyenne_satisfaction_init' => 'moyenne_satisfaction_init',
        'ponderation_satisfaction_init' => 'ponderation_satisfaction_init',
        'date_satisfaction_init' => 'date_satisfaction_init',
        'taux_reussite_evaluation_init' => 'taux_reussite_evaluation_init',
        'ponderation_evaluation_init' => 'ponderation_evaluation_init',
        'date_evaluation_init' => 'date_evaluation_init',
        'stripe_catalogue_public_payment_strategy_particulier' => 'stripe_catalogue_public_payment_strategy_particulier',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'stripe_catalogue_public_payment_strategy_entreprise',
        'paiement_acompte_cp' => 'paiement_acompte_cp',
        'id_formateur' => 'id_formateur',
        'id_externe_formateur' => 'id_externe_formateur',
        'id_entreprise_formateur' => 'id_entreprise_formateur',
        'formateurs' => 'formateurs',
        'formateurs_ids_externes' => 'formateurs_ids_externes',
        'competences_ids' => 'competences_ids',
        'competences_list' => 'competences_list',
        'competences_requises_ids' => 'competences_requises_ids',
        'competences_requises' => 'competences_requises',
        'certification_code' => 'certification_code',
        'blocs_competences' => 'blocs_competences',
        'blocs_competences_modifiables' => 'blocs_competences_modifiables',
        'formacode' => 'formacode',
        'id_specialite' => 'id_specialite',
        'specialite_code' => 'specialite_code',
        'codes_modalites_admission' => 'codes_modalites_admission',
        'concerned_by_passeport_prevention' => 'concerned_by_passeport_prevention',
        'type_document_delivre' => 'type_document_delivre',
        'type_jdr' => 'type_jdr',
        'nom_jdr' => 'nom_jdr',
        'mode_obtention_jdr' => 'mode_obtention_jdr',
        'competence_rome_codes' => 'competence_rome_codes',
        'eligible_dpc' => 'eligible_dpc',
        'orientations_dpc' => 'orientations_dpc',
        'num_programme_dpc' => 'num_programme_dpc',
        'points_forts' => 'points_forts',
        'id_centre_de_formation' => 'id_centre_de_formation',
        'modules_inclues_ids' => 'modules_inclues_ids',
        'modules_inclues_ids_externes' => 'modules_inclues_ids_externes',
        'description' => 'description',
        'objectif' => 'objectif',
        'modalites_pedagogiques' => 'modalites_pedagogiques',
        'type_reconnaissance' => 'type_reconnaissance',
        'indicateurs_resultat' => 'indicateurs_resultat',
        'moyens_supports_pedagogiques' => 'moyens_supports_pedagogiques',
        'public_vise' => 'public_vise',
        'pre_requis' => 'pre_requis',
        'infos_admission' => 'infos_admission',
        'modalites_devaluation' => 'modalites_devaluation',
        'accessibilite' => 'accessibilite',
        'profil_formateurs' => 'profil_formateurs',
        'stripe_catalogue_public_module_help_text_particulier' => 'stripe_catalogue_public_module_help_text_particulier',
        'stripe_catalogue_public_module_help_text_entreprise' => 'stripe_catalogue_public_module_help_text_entreprise'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'intitule' => 'setIntitule',
        'intitule_court' => 'setIntituleCourt',
        'numero_complet' => 'setNumeroComplet',
        'numero_comptable' => 'setNumeroComptable',
        'slug' => 'setSlug',
        'id_salle_de_formation' => 'setIdSalleDeFormation',
        'catalogue_limited_visibility' => 'setCatalogueLimitedVisibility',
        'formation_prioritaire' => 'setFormationPrioritaire',
        'mention_a_partir_de' => 'setMentionAPartirDe',
        'include_in_bpf' => 'setIncludeInBpf',
        'cache_note_moyenne' => 'setCacheNoteMoyenne',
        'cache_taux_reussite' => 'setCacheTauxReussite',
        'id_externe' => 'setIdExterne',
        'id_categorie_module' => 'setIdCategorieModule',
        'categorie_module_intitule' => 'setCategorieModuleIntitule',
        'id_categorie_produit' => 'setIdCategorieProduit',
        'mode_organisation' => 'setModeOrganisation',
        'lms_custom_url' => 'setLmsCustomUrl',
        'objectif_par_defaut' => 'setObjectifParDefaut',
        'nouveaute' => 'setNouveaute',
        'catalogue' => 'setCatalogue',
        'eligible_cpf' => 'setEligibleCpf',
        'color' => 'setColor',
        'color_adf_par_defaut' => 'setColorAdfParDefaut',
        'id_responsable' => 'setIdResponsable',
        'duree_de_validite' => 'setDureeDeValidite',
        'description_meta' => 'setDescriptionMeta',
        'commentaires_devis' => 'setCommentairesDevis',
        'infos_adf' => 'setInfosAdf',
        'duree_heures' => 'setDureeHeures',
        'import_jours' => 'setImportJours',
        'import_creneaux' => 'setImportCreneaux',
        'import_duree' => 'setImportDuree',
        'interval_duree' => 'setIntervalDuree',
        'interval_offset' => 'setIntervalOffset',
        'duree_plage_jours' => 'setDureePlageJours',
        'nb_participants_min' => 'setNbParticipantsMin',
        'nb_participants' => 'setNbParticipants',
        'prix' => 'setPrix',
        'prix_intra' => 'setPrixIntra',
        'prix_inter_category_1' => 'setPrixInterCategory1',
        'prix_intra_category_1' => 'setPrixIntraCategory1',
        'prix_achat' => 'setPrixAchat',
        'prix_edof' => 'setPrixEdof',
        'hors_formation_dates' => 'setHorsFormationDates',
        'hors_formation_prix_par_jour' => 'setHorsFormationPrixParJour',
        'langue' => 'setLangue',
        'type_parcours_id' => 'setTypeParcoursId',
        'niveau_entree_id' => 'setNiveauEntreeId',
        'objectif_general_id' => 'setObjectifGeneralId',
        'frais_certif_inclus' => 'setFraisCertifInclus',
        'frais_anpec' => 'setFraisAnpec',
        'detail_frais_anpec' => 'setDetailFraisAnpec',
        'satisfaction_evaluable' => 'setSatisfactionEvaluable',
        'evaluation_evaluable' => 'setEvaluationEvaluable',
        'moyenne_satisfaction_init' => 'setMoyenneSatisfactionInit',
        'ponderation_satisfaction_init' => 'setPonderationSatisfactionInit',
        'date_satisfaction_init' => 'setDateSatisfactionInit',
        'taux_reussite_evaluation_init' => 'setTauxReussiteEvaluationInit',
        'ponderation_evaluation_init' => 'setPonderationEvaluationInit',
        'date_evaluation_init' => 'setDateEvaluationInit',
        'stripe_catalogue_public_payment_strategy_particulier' => 'setStripeCataloguePublicPaymentStrategyParticulier',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'setStripeCataloguePublicPaymentStrategyEntreprise',
        'paiement_acompte_cp' => 'setPaiementAcompteCp',
        'id_formateur' => 'setIdFormateur',
        'id_externe_formateur' => 'setIdExterneFormateur',
        'id_entreprise_formateur' => 'setIdEntrepriseFormateur',
        'formateurs' => 'setFormateurs',
        'formateurs_ids_externes' => 'setFormateursIdsExternes',
        'competences_ids' => 'setCompetencesIds',
        'competences_list' => 'setCompetencesList',
        'competences_requises_ids' => 'setCompetencesRequisesIds',
        'competences_requises' => 'setCompetencesRequises',
        'certification_code' => 'setCertificationCode',
        'blocs_competences' => 'setBlocsCompetences',
        'blocs_competences_modifiables' => 'setBlocsCompetencesModifiables',
        'formacode' => 'setFormacode',
        'id_specialite' => 'setIdSpecialite',
        'specialite_code' => 'setSpecialiteCode',
        'codes_modalites_admission' => 'setCodesModalitesAdmission',
        'concerned_by_passeport_prevention' => 'setConcernedByPasseportPrevention',
        'type_document_delivre' => 'setTypeDocumentDelivre',
        'type_jdr' => 'setTypeJdr',
        'nom_jdr' => 'setNomJdr',
        'mode_obtention_jdr' => 'setModeObtentionJdr',
        'competence_rome_codes' => 'setCompetenceRomeCodes',
        'eligible_dpc' => 'setEligibleDpc',
        'orientations_dpc' => 'setOrientationsDpc',
        'num_programme_dpc' => 'setNumProgrammeDpc',
        'points_forts' => 'setPointsForts',
        'id_centre_de_formation' => 'setIdCentreDeFormation',
        'modules_inclues_ids' => 'setModulesIncluesIds',
        'modules_inclues_ids_externes' => 'setModulesIncluesIdsExternes',
        'description' => 'setDescription',
        'objectif' => 'setObjectif',
        'modalites_pedagogiques' => 'setModalitesPedagogiques',
        'type_reconnaissance' => 'setTypeReconnaissance',
        'indicateurs_resultat' => 'setIndicateursResultat',
        'moyens_supports_pedagogiques' => 'setMoyensSupportsPedagogiques',
        'public_vise' => 'setPublicVise',
        'pre_requis' => 'setPreRequis',
        'infos_admission' => 'setInfosAdmission',
        'modalites_devaluation' => 'setModalitesDevaluation',
        'accessibilite' => 'setAccessibilite',
        'profil_formateurs' => 'setProfilFormateurs',
        'stripe_catalogue_public_module_help_text_particulier' => 'setStripeCataloguePublicModuleHelpTextParticulier',
        'stripe_catalogue_public_module_help_text_entreprise' => 'setStripeCataloguePublicModuleHelpTextEntreprise'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'intitule' => 'getIntitule',
        'intitule_court' => 'getIntituleCourt',
        'numero_complet' => 'getNumeroComplet',
        'numero_comptable' => 'getNumeroComptable',
        'slug' => 'getSlug',
        'id_salle_de_formation' => 'getIdSalleDeFormation',
        'catalogue_limited_visibility' => 'getCatalogueLimitedVisibility',
        'formation_prioritaire' => 'getFormationPrioritaire',
        'mention_a_partir_de' => 'getMentionAPartirDe',
        'include_in_bpf' => 'getIncludeInBpf',
        'cache_note_moyenne' => 'getCacheNoteMoyenne',
        'cache_taux_reussite' => 'getCacheTauxReussite',
        'id_externe' => 'getIdExterne',
        'id_categorie_module' => 'getIdCategorieModule',
        'categorie_module_intitule' => 'getCategorieModuleIntitule',
        'id_categorie_produit' => 'getIdCategorieProduit',
        'mode_organisation' => 'getModeOrganisation',
        'lms_custom_url' => 'getLmsCustomUrl',
        'objectif_par_defaut' => 'getObjectifParDefaut',
        'nouveaute' => 'getNouveaute',
        'catalogue' => 'getCatalogue',
        'eligible_cpf' => 'getEligibleCpf',
        'color' => 'getColor',
        'color_adf_par_defaut' => 'getColorAdfParDefaut',
        'id_responsable' => 'getIdResponsable',
        'duree_de_validite' => 'getDureeDeValidite',
        'description_meta' => 'getDescriptionMeta',
        'commentaires_devis' => 'getCommentairesDevis',
        'infos_adf' => 'getInfosAdf',
        'duree_heures' => 'getDureeHeures',
        'import_jours' => 'getImportJours',
        'import_creneaux' => 'getImportCreneaux',
        'import_duree' => 'getImportDuree',
        'interval_duree' => 'getIntervalDuree',
        'interval_offset' => 'getIntervalOffset',
        'duree_plage_jours' => 'getDureePlageJours',
        'nb_participants_min' => 'getNbParticipantsMin',
        'nb_participants' => 'getNbParticipants',
        'prix' => 'getPrix',
        'prix_intra' => 'getPrixIntra',
        'prix_inter_category_1' => 'getPrixInterCategory1',
        'prix_intra_category_1' => 'getPrixIntraCategory1',
        'prix_achat' => 'getPrixAchat',
        'prix_edof' => 'getPrixEdof',
        'hors_formation_dates' => 'getHorsFormationDates',
        'hors_formation_prix_par_jour' => 'getHorsFormationPrixParJour',
        'langue' => 'getLangue',
        'type_parcours_id' => 'getTypeParcoursId',
        'niveau_entree_id' => 'getNiveauEntreeId',
        'objectif_general_id' => 'getObjectifGeneralId',
        'frais_certif_inclus' => 'getFraisCertifInclus',
        'frais_anpec' => 'getFraisAnpec',
        'detail_frais_anpec' => 'getDetailFraisAnpec',
        'satisfaction_evaluable' => 'getSatisfactionEvaluable',
        'evaluation_evaluable' => 'getEvaluationEvaluable',
        'moyenne_satisfaction_init' => 'getMoyenneSatisfactionInit',
        'ponderation_satisfaction_init' => 'getPonderationSatisfactionInit',
        'date_satisfaction_init' => 'getDateSatisfactionInit',
        'taux_reussite_evaluation_init' => 'getTauxReussiteEvaluationInit',
        'ponderation_evaluation_init' => 'getPonderationEvaluationInit',
        'date_evaluation_init' => 'getDateEvaluationInit',
        'stripe_catalogue_public_payment_strategy_particulier' => 'getStripeCataloguePublicPaymentStrategyParticulier',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'getStripeCataloguePublicPaymentStrategyEntreprise',
        'paiement_acompte_cp' => 'getPaiementAcompteCp',
        'id_formateur' => 'getIdFormateur',
        'id_externe_formateur' => 'getIdExterneFormateur',
        'id_entreprise_formateur' => 'getIdEntrepriseFormateur',
        'formateurs' => 'getFormateurs',
        'formateurs_ids_externes' => 'getFormateursIdsExternes',
        'competences_ids' => 'getCompetencesIds',
        'competences_list' => 'getCompetencesList',
        'competences_requises_ids' => 'getCompetencesRequisesIds',
        'competences_requises' => 'getCompetencesRequises',
        'certification_code' => 'getCertificationCode',
        'blocs_competences' => 'getBlocsCompetences',
        'blocs_competences_modifiables' => 'getBlocsCompetencesModifiables',
        'formacode' => 'getFormacode',
        'id_specialite' => 'getIdSpecialite',
        'specialite_code' => 'getSpecialiteCode',
        'codes_modalites_admission' => 'getCodesModalitesAdmission',
        'concerned_by_passeport_prevention' => 'getConcernedByPasseportPrevention',
        'type_document_delivre' => 'getTypeDocumentDelivre',
        'type_jdr' => 'getTypeJdr',
        'nom_jdr' => 'getNomJdr',
        'mode_obtention_jdr' => 'getModeObtentionJdr',
        'competence_rome_codes' => 'getCompetenceRomeCodes',
        'eligible_dpc' => 'getEligibleDpc',
        'orientations_dpc' => 'getOrientationsDpc',
        'num_programme_dpc' => 'getNumProgrammeDpc',
        'points_forts' => 'getPointsForts',
        'id_centre_de_formation' => 'getIdCentreDeFormation',
        'modules_inclues_ids' => 'getModulesIncluesIds',
        'modules_inclues_ids_externes' => 'getModulesIncluesIdsExternes',
        'description' => 'getDescription',
        'objectif' => 'getObjectif',
        'modalites_pedagogiques' => 'getModalitesPedagogiques',
        'type_reconnaissance' => 'getTypeReconnaissance',
        'indicateurs_resultat' => 'getIndicateursResultat',
        'moyens_supports_pedagogiques' => 'getMoyensSupportsPedagogiques',
        'public_vise' => 'getPublicVise',
        'pre_requis' => 'getPreRequis',
        'infos_admission' => 'getInfosAdmission',
        'modalites_devaluation' => 'getModalitesDevaluation',
        'accessibilite' => 'getAccessibilite',
        'profil_formateurs' => 'getProfilFormateurs',
        'stripe_catalogue_public_module_help_text_particulier' => 'getStripeCataloguePublicModuleHelpTextParticulier',
        'stripe_catalogue_public_module_help_text_entreprise' => 'getStripeCataloguePublicModuleHelpTextEntreprise'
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

    public const MODE_ORGANISATION_PRESENTIEL = 'presentiel';
    public const MODE_ORGANISATION_ELEARNING_SYNC = 'elearning_sync';
    public const MODE_ORGANISATION_ELEARNING_ASYNC = 'elearning_async';
    public const MODE_ORGANISATION_STAGE = 'stage';
    public const MODE_ORGANISATION_MIXTE = 'mixte';
    public const OBJECTIF_PAR_DEFAUT_NIVEAU12 = 'niveau12';
    public const OBJECTIF_PAR_DEFAUT_NIVEAU3 = 'niveau3';
    public const OBJECTIF_PAR_DEFAUT_NIVEAU4 = 'niveau4';
    public const OBJECTIF_PAR_DEFAUT_NIVEAU5 = 'niveau5';
    public const OBJECTIF_PAR_DEFAUT_NIVEAU2 = 'niveau2';
    public const OBJECTIF_PAR_DEFAUT_CQP_SANS = 'cqp_sans';
    public const OBJECTIF_PAR_DEFAUT_CQP_RS = 'cqp_rs';
    public const OBJECTIF_PAR_DEFAUT_CQP_NON_RS = 'cqp_non_rs';
    public const OBJECTIF_PAR_DEFAUT_AUTRES = 'autres';
    public const OBJECTIF_PAR_DEFAUT_BILAN = 'bilan';
    public const OBJECTIF_PAR_DEFAUT_ACCOMPAGNEMENT = 'accompagnement';
    public const LANGUE_FR = 'FR';
    public const LANGUE_EN = 'EN';
    public const LANGUE_AR = 'AR';
    public const LANGUE_DE = 'DE';
    public const LANGUE_BN = 'BN';
    public const LANGUE_ZH = 'ZH';
    public const LANGUE_DA = 'DA';
    public const LANGUE_ES = 'ES';
    public const LANGUE_EL = 'EL';
    public const LANGUE_HE = 'HE';
    public const LANGUE_HI = 'HI';
    public const LANGUE_HU = 'HU';
    public const LANGUE_ID = 'ID';
    public const LANGUE_RU = 'RU';
    public const LANGUE_IT = 'IT';
    public const LANGUE_JA = 'JA';
    public const LANGUE_JV = 'JV';
    public const LANGUE_XX = 'XX';
    public const LANGUE_LA = 'LA';
    public const LANGUE_MS = 'MS';
    public const LANGUE_NL = 'NL';
    public const LANGUE_NO = 'NO';
    public const LANGUE_PL = 'PL';
    public const LANGUE_PA = 'PA';
    public const LANGUE_RO = 'RO';
    public const LANGUE_SV = 'SV';
    public const LANGUE_CS = 'CS';
    public const LANGUE_TR = 'TR';
    public const LANGUE_UK = 'UK';
    public const LANGUE_PT = 'PT';
    public const TYPE_PARCOURS_ID__0 = '0';
    public const TYPE_PARCOURS_ID__1 = '1';
    public const TYPE_PARCOURS_ID__2 = '2';
    public const TYPE_PARCOURS_ID__3 = '3';
    public const TYPE_PARCOURS_ID__4 = '4';
    public const NIVEAU_ENTREE_ID__9 = '9';
    public const NIVEAU_ENTREE_ID__2 = '2';
    public const NIVEAU_ENTREE_ID__3 = '3';
    public const NIVEAU_ENTREE_ID__4 = '4';
    public const NIVEAU_ENTREE_ID__5 = '5';
    public const NIVEAU_ENTREE_ID__6 = '6';
    public const NIVEAU_ENTREE_ID__7 = '7';
    public const NIVEAU_ENTREE_ID__8 = '8';
    public const OBJECTIF_GENERAL_ID__0 = '0';
    public const OBJECTIF_GENERAL_ID__2 = '2';
    public const OBJECTIF_GENERAL_ID__4 = '4';
    public const OBJECTIF_GENERAL_ID__5 = '5';
    public const OBJECTIF_GENERAL_ID__6 = '6';
    public const OBJECTIF_GENERAL_ID__7 = '7';
    public const OBJECTIF_GENERAL_ID__8 = '8';
    public const OBJECTIF_GENERAL_ID__9 = '9';
    public const STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_PARTICULIER_NO = 'no';
    public const STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_PARTICULIER_MAYBE = 'maybe';
    public const STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_PARTICULIER_YES = 'yes';
    public const STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_ENTREPRISE_NO = 'no';
    public const STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_ENTREPRISE_MAYBE = 'maybe';
    public const STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_ENTREPRISE_YES = 'yes';
    public const TYPE_DOCUMENT_DELIVRE_ATTESTATION_FORMATION = 'attestation_formation';
    public const TYPE_DOCUMENT_DELIVRE_JUSTIFICATIF_REUSSITE = 'justificatif_reussite';
    public const TYPE_JDR_DIPLOME = 'DIPLOME';
    public const TYPE_JDR_TITRE = 'TITRE';
    public const TYPE_JDR_HABILITATION = 'HABILITATION';
    public const TYPE_JDR_CERTIFICAT = 'CERTIFICAT';
    public const MODE_OBTENTION_JDR_PAR_ADMISSION = 'PAR_ADMISSION';
    public const MODE_OBTENTION_JDR_PAR_SCORING = 'PAR_SCORING';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getModeOrganisationAllowableValues()
    {
        return [
            self::MODE_ORGANISATION_PRESENTIEL,
            self::MODE_ORGANISATION_ELEARNING_SYNC,
            self::MODE_ORGANISATION_ELEARNING_ASYNC,
            self::MODE_ORGANISATION_STAGE,
            self::MODE_ORGANISATION_MIXTE,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getObjectifParDefautAllowableValues()
    {
        return [
            self::OBJECTIF_PAR_DEFAUT_NIVEAU12,
            self::OBJECTIF_PAR_DEFAUT_NIVEAU3,
            self::OBJECTIF_PAR_DEFAUT_NIVEAU4,
            self::OBJECTIF_PAR_DEFAUT_NIVEAU5,
            self::OBJECTIF_PAR_DEFAUT_NIVEAU2,
            self::OBJECTIF_PAR_DEFAUT_CQP_SANS,
            self::OBJECTIF_PAR_DEFAUT_CQP_RS,
            self::OBJECTIF_PAR_DEFAUT_CQP_NON_RS,
            self::OBJECTIF_PAR_DEFAUT_AUTRES,
            self::OBJECTIF_PAR_DEFAUT_BILAN,
            self::OBJECTIF_PAR_DEFAUT_ACCOMPAGNEMENT,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getLangueAllowableValues()
    {
        return [
            self::LANGUE_FR,
            self::LANGUE_EN,
            self::LANGUE_AR,
            self::LANGUE_DE,
            self::LANGUE_BN,
            self::LANGUE_ZH,
            self::LANGUE_DA,
            self::LANGUE_ES,
            self::LANGUE_EL,
            self::LANGUE_HE,
            self::LANGUE_HI,
            self::LANGUE_HU,
            self::LANGUE_ID,
            self::LANGUE_RU,
            self::LANGUE_IT,
            self::LANGUE_JA,
            self::LANGUE_JV,
            self::LANGUE_XX,
            self::LANGUE_LA,
            self::LANGUE_MS,
            self::LANGUE_NL,
            self::LANGUE_NO,
            self::LANGUE_PL,
            self::LANGUE_PA,
            self::LANGUE_RO,
            self::LANGUE_SV,
            self::LANGUE_CS,
            self::LANGUE_TR,
            self::LANGUE_UK,
            self::LANGUE_PT,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getTypeParcoursIdAllowableValues()
    {
        return [
            self::TYPE_PARCOURS_ID__0,
            self::TYPE_PARCOURS_ID__1,
            self::TYPE_PARCOURS_ID__2,
            self::TYPE_PARCOURS_ID__3,
            self::TYPE_PARCOURS_ID__4,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getNiveauEntreeIdAllowableValues()
    {
        return [
            self::NIVEAU_ENTREE_ID__9,
            self::NIVEAU_ENTREE_ID__2,
            self::NIVEAU_ENTREE_ID__3,
            self::NIVEAU_ENTREE_ID__4,
            self::NIVEAU_ENTREE_ID__5,
            self::NIVEAU_ENTREE_ID__6,
            self::NIVEAU_ENTREE_ID__7,
            self::NIVEAU_ENTREE_ID__8,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getObjectifGeneralIdAllowableValues()
    {
        return [
            self::OBJECTIF_GENERAL_ID__0,
            self::OBJECTIF_GENERAL_ID__2,
            self::OBJECTIF_GENERAL_ID__4,
            self::OBJECTIF_GENERAL_ID__5,
            self::OBJECTIF_GENERAL_ID__6,
            self::OBJECTIF_GENERAL_ID__7,
            self::OBJECTIF_GENERAL_ID__8,
            self::OBJECTIF_GENERAL_ID__9,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getStripeCataloguePublicPaymentStrategyParticulierAllowableValues()
    {
        return [
            self::STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_PARTICULIER_NO,
            self::STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_PARTICULIER_MAYBE,
            self::STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_PARTICULIER_YES,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getStripeCataloguePublicPaymentStrategyEntrepriseAllowableValues()
    {
        return [
            self::STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_ENTREPRISE_NO,
            self::STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_ENTREPRISE_MAYBE,
            self::STRIPE_CATALOGUE_PUBLIC_PAYMENT_STRATEGY_ENTREPRISE_YES,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getTypeDocumentDelivreAllowableValues()
    {
        return [
            self::TYPE_DOCUMENT_DELIVRE_ATTESTATION_FORMATION,
            self::TYPE_DOCUMENT_DELIVRE_JUSTIFICATIF_REUSSITE,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getTypeJdrAllowableValues()
    {
        return [
            self::TYPE_JDR_DIPLOME,
            self::TYPE_JDR_TITRE,
            self::TYPE_JDR_HABILITATION,
            self::TYPE_JDR_CERTIFICAT,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public static function getModeObtentionJdrAllowableValues()
    {
        return [
            self::MODE_OBTENTION_JDR_PAR_ADMISSION,
            self::MODE_OBTENTION_JDR_PAR_SCORING,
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
        $this->setIfExists('intitule', $data ?? [], null);
        $this->setIfExists('intitule_court', $data ?? [], null);
        $this->setIfExists('numero_complet', $data ?? [], null);
        $this->setIfExists('numero_comptable', $data ?? [], null);
        $this->setIfExists('slug', $data ?? [], null);
        $this->setIfExists('id_salle_de_formation', $data ?? [], null);
        $this->setIfExists('catalogue_limited_visibility', $data ?? [], null);
        $this->setIfExists('formation_prioritaire', $data ?? [], null);
        $this->setIfExists('mention_a_partir_de', $data ?? [], null);
        $this->setIfExists('include_in_bpf', $data ?? [], null);
        $this->setIfExists('cache_note_moyenne', $data ?? [], null);
        $this->setIfExists('cache_taux_reussite', $data ?? [], null);
        $this->setIfExists('id_externe', $data ?? [], null);
        $this->setIfExists('id_categorie_module', $data ?? [], null);
        $this->setIfExists('categorie_module_intitule', $data ?? [], null);
        $this->setIfExists('id_categorie_produit', $data ?? [], null);
        $this->setIfExists('mode_organisation', $data ?? [], null);
        $this->setIfExists('lms_custom_url', $data ?? [], null);
        $this->setIfExists('objectif_par_defaut', $data ?? [], null);
        $this->setIfExists('nouveaute', $data ?? [], null);
        $this->setIfExists('catalogue', $data ?? [], null);
        $this->setIfExists('eligible_cpf', $data ?? [], null);
        $this->setIfExists('color', $data ?? [], null);
        $this->setIfExists('color_adf_par_defaut', $data ?? [], null);
        $this->setIfExists('id_responsable', $data ?? [], null);
        $this->setIfExists('duree_de_validite', $data ?? [], null);
        $this->setIfExists('description_meta', $data ?? [], null);
        $this->setIfExists('commentaires_devis', $data ?? [], null);
        $this->setIfExists('infos_adf', $data ?? [], null);
        $this->setIfExists('duree_heures', $data ?? [], null);
        $this->setIfExists('import_jours', $data ?? [], null);
        $this->setIfExists('import_creneaux', $data ?? [], null);
        $this->setIfExists('import_duree', $data ?? [], null);
        $this->setIfExists('interval_duree', $data ?? [], null);
        $this->setIfExists('interval_offset', $data ?? [], null);
        $this->setIfExists('duree_plage_jours', $data ?? [], null);
        $this->setIfExists('nb_participants_min', $data ?? [], null);
        $this->setIfExists('nb_participants', $data ?? [], null);
        $this->setIfExists('prix', $data ?? [], null);
        $this->setIfExists('prix_intra', $data ?? [], null);
        $this->setIfExists('prix_inter_category_1', $data ?? [], null);
        $this->setIfExists('prix_intra_category_1', $data ?? [], null);
        $this->setIfExists('prix_achat', $data ?? [], null);
        $this->setIfExists('prix_edof', $data ?? [], null);
        $this->setIfExists('hors_formation_dates', $data ?? [], null);
        $this->setIfExists('hors_formation_prix_par_jour', $data ?? [], null);
        $this->setIfExists('langue', $data ?? [], null);
        $this->setIfExists('type_parcours_id', $data ?? [], null);
        $this->setIfExists('niveau_entree_id', $data ?? [], null);
        $this->setIfExists('objectif_general_id', $data ?? [], null);
        $this->setIfExists('frais_certif_inclus', $data ?? [], null);
        $this->setIfExists('frais_anpec', $data ?? [], null);
        $this->setIfExists('detail_frais_anpec', $data ?? [], null);
        $this->setIfExists('satisfaction_evaluable', $data ?? [], null);
        $this->setIfExists('evaluation_evaluable', $data ?? [], null);
        $this->setIfExists('moyenne_satisfaction_init', $data ?? [], null);
        $this->setIfExists('ponderation_satisfaction_init', $data ?? [], null);
        $this->setIfExists('date_satisfaction_init', $data ?? [], null);
        $this->setIfExists('taux_reussite_evaluation_init', $data ?? [], null);
        $this->setIfExists('ponderation_evaluation_init', $data ?? [], null);
        $this->setIfExists('date_evaluation_init', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_payment_strategy_particulier', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_payment_strategy_entreprise', $data ?? [], null);
        $this->setIfExists('paiement_acompte_cp', $data ?? [], null);
        $this->setIfExists('id_formateur', $data ?? [], null);
        $this->setIfExists('id_externe_formateur', $data ?? [], null);
        $this->setIfExists('id_entreprise_formateur', $data ?? [], null);
        $this->setIfExists('formateurs', $data ?? [], null);
        $this->setIfExists('formateurs_ids_externes', $data ?? [], null);
        $this->setIfExists('competences_ids', $data ?? [], null);
        $this->setIfExists('competences_list', $data ?? [], null);
        $this->setIfExists('competences_requises_ids', $data ?? [], null);
        $this->setIfExists('competences_requises', $data ?? [], null);
        $this->setIfExists('certification_code', $data ?? [], null);
        $this->setIfExists('blocs_competences', $data ?? [], null);
        $this->setIfExists('blocs_competences_modifiables', $data ?? [], null);
        $this->setIfExists('formacode', $data ?? [], null);
        $this->setIfExists('id_specialite', $data ?? [], null);
        $this->setIfExists('specialite_code', $data ?? [], null);
        $this->setIfExists('codes_modalites_admission', $data ?? [], null);
        $this->setIfExists('concerned_by_passeport_prevention', $data ?? [], null);
        $this->setIfExists('type_document_delivre', $data ?? [], null);
        $this->setIfExists('type_jdr', $data ?? [], null);
        $this->setIfExists('nom_jdr', $data ?? [], null);
        $this->setIfExists('mode_obtention_jdr', $data ?? [], null);
        $this->setIfExists('competence_rome_codes', $data ?? [], null);
        $this->setIfExists('eligible_dpc', $data ?? [], null);
        $this->setIfExists('orientations_dpc', $data ?? [], null);
        $this->setIfExists('num_programme_dpc', $data ?? [], null);
        $this->setIfExists('points_forts', $data ?? [], null);
        $this->setIfExists('id_centre_de_formation', $data ?? [], null);
        $this->setIfExists('modules_inclues_ids', $data ?? [], null);
        $this->setIfExists('modules_inclues_ids_externes', $data ?? [], null);
        $this->setIfExists('description', $data ?? [], null);
        $this->setIfExists('objectif', $data ?? [], null);
        $this->setIfExists('modalites_pedagogiques', $data ?? [], null);
        $this->setIfExists('type_reconnaissance', $data ?? [], null);
        $this->setIfExists('indicateurs_resultat', $data ?? [], null);
        $this->setIfExists('moyens_supports_pedagogiques', $data ?? [], null);
        $this->setIfExists('public_vise', $data ?? [], null);
        $this->setIfExists('pre_requis', $data ?? [], null);
        $this->setIfExists('infos_admission', $data ?? [], null);
        $this->setIfExists('modalites_devaluation', $data ?? [], null);
        $this->setIfExists('accessibilite', $data ?? [], null);
        $this->setIfExists('profil_formateurs', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_module_help_text_particulier', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_module_help_text_entreprise', $data ?? [], null);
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

        if ($this->container['intitule'] === null) {
            $invalidProperties[] = "'intitule' can't be null";
        }
        $allowedValues = self::getModeOrganisationAllowableValues();
        if (!is_null($this->container['mode_organisation']) && !in_array($this->container['mode_organisation'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'mode_organisation', must be one of '%s'",
                $this->container['mode_organisation'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getObjectifParDefautAllowableValues();
        if (!is_null($this->container['objectif_par_defaut']) && !in_array($this->container['objectif_par_defaut'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'objectif_par_defaut', must be one of '%s'",
                $this->container['objectif_par_defaut'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getLangueAllowableValues();
        if (!is_null($this->container['langue']) && !in_array($this->container['langue'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'langue', must be one of '%s'",
                $this->container['langue'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getTypeParcoursIdAllowableValues();
        if (!is_null($this->container['type_parcours_id']) && !in_array($this->container['type_parcours_id'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'type_parcours_id', must be one of '%s'",
                $this->container['type_parcours_id'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getNiveauEntreeIdAllowableValues();
        if (!is_null($this->container['niveau_entree_id']) && !in_array($this->container['niveau_entree_id'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'niveau_entree_id', must be one of '%s'",
                $this->container['niveau_entree_id'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getObjectifGeneralIdAllowableValues();
        if (!is_null($this->container['objectif_general_id']) && !in_array($this->container['objectif_general_id'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'objectif_general_id', must be one of '%s'",
                $this->container['objectif_general_id'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getStripeCataloguePublicPaymentStrategyParticulierAllowableValues();
        if (!is_null($this->container['stripe_catalogue_public_payment_strategy_particulier']) && !in_array($this->container['stripe_catalogue_public_payment_strategy_particulier'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'stripe_catalogue_public_payment_strategy_particulier', must be one of '%s'",
                $this->container['stripe_catalogue_public_payment_strategy_particulier'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getStripeCataloguePublicPaymentStrategyEntrepriseAllowableValues();
        if (!is_null($this->container['stripe_catalogue_public_payment_strategy_entreprise']) && !in_array($this->container['stripe_catalogue_public_payment_strategy_entreprise'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'stripe_catalogue_public_payment_strategy_entreprise', must be one of '%s'",
                $this->container['stripe_catalogue_public_payment_strategy_entreprise'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getTypeDocumentDelivreAllowableValues();
        if (!is_null($this->container['type_document_delivre']) && !in_array($this->container['type_document_delivre'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'type_document_delivre', must be one of '%s'",
                $this->container['type_document_delivre'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getTypeJdrAllowableValues();
        if (!is_null($this->container['type_jdr']) && !in_array($this->container['type_jdr'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'type_jdr', must be one of '%s'",
                $this->container['type_jdr'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = self::getModeObtentionJdrAllowableValues();
        if (!is_null($this->container['mode_obtention_jdr']) && !in_array($this->container['mode_obtention_jdr'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'mode_obtention_jdr', must be one of '%s'",
                $this->container['mode_obtention_jdr'],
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
     * Gets intitule
     *
     * @return string
     */
    public function getIntitule(): string
    {
        return $this->container['intitule'];
    }

    /**
     * Sets intitule
     *
     * @param string $intitule Intitulé du module. Max : 255 caractères.
     *
     * @return $this
     */
    public function setIntitule(string $intitule): static
    {
        if (is_null($intitule)) {
            throw new InvalidArgumentException('non-nullable intitule cannot be null');
        }
        $this->container['intitule'] = $intitule;

        return $this;
    }

    /**
     * Gets intitule_court
     *
     * @return string|null
     */
    public function getIntituleCourt(): ?string
    {
        return $this->container['intitule_court'];
    }

    /**
     * Sets intitule_court
     *
     * @param string|null $intitule_court Max : 255 caractères.
     *
     * @return $this
     */
    public function setIntituleCourt(?string $intitule_court): static
    {
        if (is_null($intitule_court)) {
            array_push($this->openAPINullablesSetToNull, 'intitule_court');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('intitule_court', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['intitule_court'] = $intitule_court;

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
     * @param string|null $numero_complet Max : 50 caractères.
     *
     * @return $this
     */
    public function setNumeroComplet(?string $numero_complet): static
    {
        if (is_null($numero_complet)) {
            array_push($this->openAPINullablesSetToNull, 'numero_complet');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('numero_complet', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['numero_complet'] = $numero_complet;

        return $this;
    }

    /**
     * Gets numero_comptable
     *
     * @return string|null
     */
    public function getNumeroComptable(): ?string
    {
        return $this->container['numero_comptable'];
    }

    /**
     * Sets numero_comptable
     *
     * @param string|null $numero_comptable Numéro de compte produit (comptabilité), au plus 40 caractères. Vide, le module reprend le compte produit configuré pour son type (formation ou hors formation). Max : 40 caractères.
     *
     * @return $this
     */
    public function setNumeroComptable(?string $numero_comptable): static
    {
        if (is_null($numero_comptable)) {
            array_push($this->openAPINullablesSetToNull, 'numero_comptable');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('numero_comptable', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['numero_comptable'] = $numero_comptable;

        return $this;
    }

    /**
     * Gets slug
     *
     * @return string|null
     */
    public function getSlug(): ?string
    {
        return $this->container['slug'];
    }

    /**
     * Sets slug
     *
     * @param string|null $slug Fin de l'URL du module sur le Catalogue Public, normalisée (minuscules, tirets). Vide, elle se déduit de l'intitulé. Max : 191 caractères.
     *
     * @return $this
     */
    public function setSlug(?string $slug): static
    {
        if (is_null($slug)) {
            array_push($this->openAPINullablesSetToNull, 'slug');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('slug', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['slug'] = $slug;

        return $this;
    }

    /**
     * Gets id_salle_de_formation
     *
     * @return int|null
     */
    public function getIdSalleDeFormation(): ?int
    {
        return $this->container['id_salle_de_formation'];
    }

    /**
     * Sets id_salle_de_formation
     *
     * @param int|null $id_salle_de_formation Salle de formation par défaut des sessions programmées depuis le module. `0` ou vide : aucune. Une salle inconnue ou désactivée renvoie 422. Min : 0.
     *
     * @return $this
     */
    public function setIdSalleDeFormation(?int $id_salle_de_formation): static
    {
        if (is_null($id_salle_de_formation)) {
            array_push($this->openAPINullablesSetToNull, 'id_salle_de_formation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_salle_de_formation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_salle_de_formation'] = $id_salle_de_formation;

        return $this;
    }

    /**
     * Gets catalogue_limited_visibility
     *
     * @return bool|null
     */
    public function getCatalogueLimitedVisibility(): ?bool
    {
        return $this->container['catalogue_limited_visibility'];
    }

    /**
     * Sets catalogue_limited_visibility
     *
     * @param bool|null $catalogue_limited_visibility Module accessible sur le Catalogue Public par son URL directe seulement, hors des listes et de la recherche.
     *
     * @return $this
     */
    public function setCatalogueLimitedVisibility(?bool $catalogue_limited_visibility): static
    {
        if (is_null($catalogue_limited_visibility)) {
            array_push($this->openAPINullablesSetToNull, 'catalogue_limited_visibility');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('catalogue_limited_visibility', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['catalogue_limited_visibility'] = $catalogue_limited_visibility;

        return $this;
    }

    /**
     * Gets formation_prioritaire
     *
     * @return bool|null
     */
    public function getFormationPrioritaire(): ?bool
    {
        return $this->container['formation_prioritaire'];
    }

    /**
     * Sets formation_prioritaire
     *
     * @param bool|null $formation_prioritaire Formation prioritaire (DPC). Exige l'option DPC du compte (422 sinon).
     *
     * @return $this
     */
    public function setFormationPrioritaire(?bool $formation_prioritaire): static
    {
        if (is_null($formation_prioritaire)) {
            array_push($this->openAPINullablesSetToNull, 'formation_prioritaire');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('formation_prioritaire', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['formation_prioritaire'] = $formation_prioritaire;

        return $this;
    }

    /**
     * Gets mention_a_partir_de
     *
     * @return bool|null
     */
    public function getMentionAPartirDe(): ?bool
    {
        return $this->container['mention_a_partir_de'];
    }

    /**
     * Sets mention_a_partir_de
     *
     * @param bool|null $mention_a_partir_de Affiche « à partir de » devant le prix sur le Catalogue Public.
     *
     * @return $this
     */
    public function setMentionAPartirDe(?bool $mention_a_partir_de): static
    {
        if (is_null($mention_a_partir_de)) {
            array_push($this->openAPINullablesSetToNull, 'mention_a_partir_de');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('mention_a_partir_de', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['mention_a_partir_de'] = $mention_a_partir_de;

        return $this;
    }

    /**
     * Gets include_in_bpf
     *
     * @return bool|null
     */
    public function getIncludeInBpf(): ?bool
    {
        return $this->container['include_in_bpf'];
    }

    /**
     * Sets include_in_bpf
     *
     * @param bool|null $include_in_bpf Module inclus dans le Bilan Pédagogique et Financier. `true` par défaut sur une formation.
     *
     * @return $this
     */
    public function setIncludeInBpf(?bool $include_in_bpf): static
    {
        if (is_null($include_in_bpf)) {
            array_push($this->openAPINullablesSetToNull, 'include_in_bpf');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('include_in_bpf', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['include_in_bpf'] = $include_in_bpf;

        return $this;
    }

    /**
     * Gets cache_note_moyenne
     *
     * @return bool|null
     */
    public function getCacheNoteMoyenne(): ?bool
    {
        return $this->container['cache_note_moyenne'];
    }

    /**
     * Sets cache_note_moyenne
     *
     * @param bool|null $cache_note_moyenne Cache la satisfaction du module sur le Catalogue Public. Toujours `true` sur un module simple exclu de la satisfaction ; `false` par défaut sinon.
     *
     * @return $this
     */
    public function setCacheNoteMoyenne(?bool $cache_note_moyenne): static
    {
        if (is_null($cache_note_moyenne)) {
            array_push($this->openAPINullablesSetToNull, 'cache_note_moyenne');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('cache_note_moyenne', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['cache_note_moyenne'] = $cache_note_moyenne;

        return $this;
    }

    /**
     * Gets cache_taux_reussite
     *
     * @return bool|null
     */
    public function getCacheTauxReussite(): ?bool
    {
        return $this->container['cache_taux_reussite'];
    }

    /**
     * Sets cache_taux_reussite
     *
     * @param bool|null $cache_taux_reussite Cache le taux de réussite du module sur le Catalogue Public. Toujours `true` sur un module simple exclu des évaluations ; `false` par défaut sinon.
     *
     * @return $this
     */
    public function setCacheTauxReussite(?bool $cache_taux_reussite): static
    {
        if (is_null($cache_taux_reussite)) {
            array_push($this->openAPINullablesSetToNull, 'cache_taux_reussite');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('cache_taux_reussite', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['cache_taux_reussite'] = $cache_taux_reussite;

        return $this;
    }

    /**
     * Gets id_externe
     *
     * @return string|null
     */
    public function getIdExterne(): ?string
    {
        return $this->container['id_externe'];
    }

    /**
     * Sets id_externe
     *
     * @param string|null $id_externe Max : 36 caractères.
     *
     * @return $this
     */
    public function setIdExterne(?string $id_externe): static
    {
        if (is_null($id_externe)) {
            array_push($this->openAPINullablesSetToNull, 'id_externe');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_externe', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_externe'] = $id_externe;

        return $this;
    }

    /**
     * Gets id_categorie_module
     *
     * @return int|null
     */
    public function getIdCategorieModule(): ?int
    {
        return $this->container['id_categorie_module'];
    }

    /**
     * Sets id_categorie_module
     *
     * @param int|null $id_categorie_module Identifiant de la catégorie de module. Alternative : `categorie_module_intitule` (utilisé seulement si `id_categorie_module` est absent). À la création, sans aucun des deux champs, le module prend la catégorie par défaut du compte ; `null` crée le module sans catégorie. Une catégorie désactivée renvoie 422, sauf en modification celle que le module porte déjà.
     *
     * @return $this
     */
    public function setIdCategorieModule(?int $id_categorie_module): static
    {
        if (is_null($id_categorie_module)) {
            array_push($this->openAPINullablesSetToNull, 'id_categorie_module');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_categorie_module', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_categorie_module'] = $id_categorie_module;

        return $this;
    }

    /**
     * Gets categorie_module_intitule
     *
     * @return string|null
     */
    public function getCategorieModuleIntitule(): ?string
    {
        return $this->container['categorie_module_intitule'];
    }

    /**
     * Sets categorie_module_intitule
     *
     * @param string|null $categorie_module_intitule Intitulé de la catégorie de module, pour la résoudre par son nom si `id_categorie_module` n'est pas fourni. Une catégorie désactivée renvoie 422. Max : 255 caractères.
     *
     * @return $this
     */
    public function setCategorieModuleIntitule(?string $categorie_module_intitule): static
    {
        if (is_null($categorie_module_intitule)) {
            array_push($this->openAPINullablesSetToNull, 'categorie_module_intitule');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('categorie_module_intitule', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['categorie_module_intitule'] = $categorie_module_intitule;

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
     * @param int|null $id_categorie_produit Identifiant de la catégorie de produit, qui doit être active (422 sinon). Une catégorie autre que la formation (≠ 1) exige l'option « Multi-Produits » sur le compte (422 sinon). En modification, seul un produit hors formation jamais programmé ni intégré à un devis change de catégorie, pour une autre catégorie hors formation active ; tout autre changement renvoie 422, dont celui d'un module de formation ou vers la formation (`1`). Renvoyer la catégorie actuelle reste sans effet, sur un module de formation comme sur un produit hors formation. Sur un produit hors formation, les champs propres à la formation renvoient 422 (spécialité, compétences, formateurs, responsable, durée de validité, objectif, CPF, DPC, paiement en ligne, nouveauté, textes pédagogiques et `description_meta`), sauf leur valeur actuelle renvoyée telle quelle.
     *
     * @return $this
     */
    public function setIdCategorieProduit(?int $id_categorie_produit): static
    {
        if (is_null($id_categorie_produit)) {
            array_push($this->openAPINullablesSetToNull, 'id_categorie_produit');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_categorie_produit', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_categorie_produit'] = $id_categorie_produit;

        return $this;
    }

    /**
     * Gets mode_organisation
     *
     * @return string|null
     */
    public function getModeOrganisation(): ?string
    {
        return $this->container['mode_organisation'];
    }

    /**
     * Sets mode_organisation
     *
     * @param string|null $mode_organisation Mode d'organisation. Valeurs : presentiel, elearning_sync, elearning_async, stage, mixte. En PATCH : renvoyer la valeur actuelle est sans effet ; un module jamais utilisé (ni session, ni inscription, ni devis) accepte tout mode ; un module utilisé ne bascule qu'entre presentiel, elearning_sync, mixte et garde tout autre mode (422 sinon). Un module qui passe en `elearning_async` perd son planning type. `null` renvoie 422.
     *
     * @return $this
     */
    public function setModeOrganisation(?string $mode_organisation): static
    {
        if (is_null($mode_organisation)) {
            array_push($this->openAPINullablesSetToNull, 'mode_organisation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('mode_organisation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getModeOrganisationAllowableValues();
        if (!is_null($mode_organisation) && !in_array($mode_organisation, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'mode_organisation', must be one of '%s'",
                    $mode_organisation,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['mode_organisation'] = $mode_organisation;

        return $this;
    }

    /**
     * Gets lms_custom_url
     *
     * @return string|null
     */
    public function getLmsCustomUrl(): ?string
    {
        return $this->container['lms_custom_url'];
    }

    /**
     * Sets lms_custom_url
     *
     * @param string|null $lms_custom_url Lien direct vers la formation e-learning sur un LMS non intégré à Dendreo, affiché aux participants sur leur extranet. Propre à la formation : 422 sur un produit hors formation. Max : 500 caractères.
     *
     * @return $this
     */
    public function setLmsCustomUrl(?string $lms_custom_url): static
    {
        if (is_null($lms_custom_url)) {
            array_push($this->openAPINullablesSetToNull, 'lms_custom_url');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('lms_custom_url', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['lms_custom_url'] = $lms_custom_url;

        return $this;
    }

    /**
     * Gets objectif_par_defaut
     *
     * @return string|null
     */
    public function getObjectifParDefaut(): ?string
    {
        return $this->container['objectif_par_defaut'];
    }

    /**
     * Sets objectif_par_defaut
     *
     * @param string|null $objectif_par_defaut 
     *
     * @return $this
     */
    public function setObjectifParDefaut(?string $objectif_par_defaut): static
    {
        if (is_null($objectif_par_defaut)) {
            array_push($this->openAPINullablesSetToNull, 'objectif_par_defaut');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('objectif_par_defaut', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getObjectifParDefautAllowableValues();
        if (!is_null($objectif_par_defaut) && !in_array($objectif_par_defaut, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'objectif_par_defaut', must be one of '%s'",
                    $objectif_par_defaut,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['objectif_par_defaut'] = $objectif_par_defaut;

        return $this;
    }

    /**
     * Gets nouveaute
     *
     * @return bool|null
     */
    public function getNouveaute(): ?bool
    {
        return $this->container['nouveaute'];
    }

    /**
     * Sets nouveaute
     *
     * @param bool|null $nouveaute 
     *
     * @return $this
     */
    public function setNouveaute(?bool $nouveaute): static
    {
        if (is_null($nouveaute)) {
            array_push($this->openAPINullablesSetToNull, 'nouveaute');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('nouveaute', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['nouveaute'] = $nouveaute;

        return $this;
    }

    /**
     * Gets catalogue
     *
     * @return bool|null
     */
    public function getCatalogue(): ?bool
    {
        return $this->container['catalogue'];
    }

    /**
     * Sets catalogue
     *
     * @param bool|null $catalogue Module présent sur le Catalogue Public. Un module en mode `stage`, dont un module composé dont tous les sous-modules sont en stage, n'y est jamais : `true` renvoie alors 422.
     *
     * @return $this
     */
    public function setCatalogue(?bool $catalogue): static
    {
        if (is_null($catalogue)) {
            array_push($this->openAPINullablesSetToNull, 'catalogue');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('catalogue', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['catalogue'] = $catalogue;

        return $this;
    }

    /**
     * Gets eligible_cpf
     *
     * @return bool|null
     */
    public function getEligibleCpf(): ?bool
    {
        return $this->container['eligible_cpf'];
    }

    /**
     * Sets eligible_cpf
     *
     * @param bool|null $eligible_cpf Éligibilité CPF. Sans ce champ, choisir une certification (`certification_code`) rend le module éligible quand le compte gère le CPF. Comme les autres champs de la section CPF (`prix_edof`, `frais_certif_inclus`, `frais_anpec`, `detail_frais_anpec`, `langue`, `objectif_general_id`, `niveau_entree_id`, `type_parcours_id`, `codes_modalites_admission`), exige la gestion CPF sur le compte (422 sinon). Sur un centre qui ne réalise que des formations éligibles au CPF, une formation est toujours éligible : `true` par défaut à la création, `false` ou vide renvoie 422.
     *
     * @return $this
     */
    public function setEligibleCpf(?bool $eligible_cpf): static
    {
        if (is_null($eligible_cpf)) {
            array_push($this->openAPINullablesSetToNull, 'eligible_cpf');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('eligible_cpf', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['eligible_cpf'] = $eligible_cpf;

        return $this;
    }

    /**
     * Gets color
     *
     * @return string|null
     */
    public function getColor(): ?string
    {
        return $this->container['color'];
    }

    /**
     * Sets color
     *
     * @param string|null $color Couleur du module dans l'agenda, en hexadécimal de 3 ou 6 caractères, avec ou sans `#`. Renvoyée préfixée `#`.
     *
     * @return $this
     */
    public function setColor(?string $color): static
    {
        if (is_null($color)) {
            array_push($this->openAPINullablesSetToNull, 'color');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('color', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['color'] = $color;

        return $this;
    }

    /**
     * Gets color_adf_par_defaut
     *
     * @return string|null
     */
    public function getColorAdfParDefaut(): ?string
    {
        return $this->container['color_adf_par_defaut'];
    }

    /**
     * Sets color_adf_par_defaut
     *
     * @param string|null $color_adf_par_defaut Couleur dans l'agenda des actions de formation programmées depuis ce module, en hexadécimal de 3 ou 6 caractères, avec ou sans `#`. Renvoyée préfixée `#`.
     *
     * @return $this
     */
    public function setColorAdfParDefaut(?string $color_adf_par_defaut): static
    {
        if (is_null($color_adf_par_defaut)) {
            array_push($this->openAPINullablesSetToNull, 'color_adf_par_defaut');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('color_adf_par_defaut', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['color_adf_par_defaut'] = $color_adf_par_defaut;

        return $this;
    }

    /**
     * Gets id_responsable
     *
     * @return int|null
     */
    public function getIdResponsable(): ?int
    {
        return $this->container['id_responsable'];
    }

    /**
     * Sets id_responsable
     *
     * @param int|null $id_responsable Administrateur responsable par défaut des actions de formation programmées depuis ce module. `0` = aucun. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setIdResponsable(?int $id_responsable): static
    {
        if (is_null($id_responsable)) {
            array_push($this->openAPINullablesSetToNull, 'id_responsable');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_responsable', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_responsable'] = $id_responsable;

        return $this;
    }

    /**
     * Gets duree_de_validite
     *
     * @return int|null
     */
    public function getDureeDeValidite(): ?int
    {
        return $this->container['duree_de_validite'];
    }

    /**
     * Sets duree_de_validite
     *
     * @param int|null $duree_de_validite Durée de validité de la formation (recyclage), en mois. Vide si permanente. À la création uniquement : en modification, une valeur différente de la valeur actuelle renvoie 422, la durée d'un module existant se modifiant depuis son onglet « Recyclages » dans Dendreo. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setDureeDeValidite(?int $duree_de_validite): static
    {
        if (is_null($duree_de_validite)) {
            array_push($this->openAPINullablesSetToNull, 'duree_de_validite');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('duree_de_validite', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['duree_de_validite'] = $duree_de_validite;

        return $this;
    }

    /**
     * Gets description_meta
     *
     * @return string|null
     */
    public function getDescriptionMeta(): ?string
    {
        return $this->container['description_meta'];
    }

    /**
     * Sets description_meta
     *
     * @param string|null $description_meta Description de la page du module au catalogue public (200 caractères recommandés). Max : 65535 caractères.
     *
     * @return $this
     */
    public function setDescriptionMeta(?string $description_meta): static
    {
        if (is_null($description_meta)) {
            array_push($this->openAPINullablesSetToNull, 'description_meta');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('description_meta', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['description_meta'] = $description_meta;

        return $this;
    }

    /**
     * Gets commentaires_devis
     *
     * @return string|null
     */
    public function getCommentairesDevis(): ?string
    {
        return $this->container['commentaires_devis'];
    }

    /**
     * Sets commentaires_devis
     *
     * @param string|null $commentaires_devis Commentaire par défaut des lignes de devis incluant ce module. Max : 65535 caractères.
     *
     * @return $this
     */
    public function setCommentairesDevis(?string $commentaires_devis): static
    {
        if (is_null($commentaires_devis)) {
            array_push($this->openAPINullablesSetToNull, 'commentaires_devis');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('commentaires_devis', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['commentaires_devis'] = $commentaires_devis;

        return $this;
    }

    /**
     * Gets infos_adf
     *
     * @return string|null
     */
    public function getInfosAdf(): ?string
    {
        return $this->container['infos_adf'];
    }

    /**
     * Sets infos_adf
     *
     * @param string|null $infos_adf Rappel affiché lors de l'utilisation du module dans une action de formation. Max : 65535 caractères.
     *
     * @return $this
     */
    public function setInfosAdf(?string $infos_adf): static
    {
        if (is_null($infos_adf)) {
            array_push($this->openAPINullablesSetToNull, 'infos_adf');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('infos_adf', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['infos_adf'] = $infos_adf;

        return $this;
    }

    /**
     * Gets duree_heures
     *
     * @return float|null
     */
    public function getDureeHeures(): ?float
    {
        return $this->container['duree_heures'];
    }

    /**
     * Sets duree_heures
     *
     * @param float|null $duree_heures Durée en heures décimales (ex. `7.5` pour 7 h 30). La virgule décimale n'est pas acceptée. Enregistrée telle quelle. Une durée inférieure à celle du planning type renvoie 422 : celui généré par les champs `import_*` à la création, celui du module en modification. À la création sans ces champs, le planning type par défaut ne garde que les journées pleines contenues dans la durée, une durée plus courte qu'une journée donnant une seule journée de cette durée ; au-delà de ces journées, le module passe en remplissage progressif. Ignorée sur un produit hors formation (`id_categorie_produit` ≠ 1), qui n'a ni durée ni planning type, comme les champs `import_*`. Min : 0. Max : 99999.
     *
     * @return $this
     */
    public function setDureeHeures(?float $duree_heures): static
    {
        if (is_null($duree_heures)) {
            array_push($this->openAPINullablesSetToNull, 'duree_heures');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('duree_heures', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['duree_heures'] = $duree_heures;

        return $this;
    }

    /**
     * Gets import_jours
     *
     * @return float|null
     */
    public function getImportJours(): ?float
    {
        return $this->container['import_jours'];
    }

    /**
     * Sets import_jours
     *
     * @param float|null $import_jours Nombre de jours pour générer le `planning_type` (à la **création** uniquement), strictement compris entre 0 et 600. `0.5` est traité comme 1 jour. Sans ce champ, le planning type reprend celui du back-office : autant de journées que le réglage du compte, chacune avec les créneaux configurés ; avec une `duree_heures`, il ne garde que les journées pleines qu'elle contient, et une durée plus courte que ces créneaux donne une seule journée en mode durée. Envoyé vide, il donne une seule journée sans créneau, comme un module enregistré sans planning dans le back-office. Sur un module e-learning asynchrone (`mode_organisation` = `elearning_async`), qui n'a pas de planning type, ce champ et les autres paramètres de planning (`import_*`, `interval_*`) renvoient 422.
     *
     * @return $this
     */
    public function setImportJours(?float $import_jours): static
    {
        if (is_null($import_jours)) {
            array_push($this->openAPINullablesSetToNull, 'import_jours');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('import_jours', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['import_jours'] = $import_jours;

        return $this;
    }

    /**
     * Gets import_creneaux
     *
     * @return string|null
     */
    public function getImportCreneaux(): ?string
    {
        return $this->container['import_creneaux'];
    }

    /**
     * Sets import_creneaux
     *
     * @param string|null $import_creneaux Créneaux du planning type, séparés par `;`. Chaque créneau au format `HH:MM-HH:MM`, ou le mot-clé `default_config` pour reprendre les créneaux configurés de l'OF. Doit respecter l'expression régulière <code>/^(default_config|([01]\\d|2[0-3]):[0-5]\\d-([01]\\d|2[0-3]):[0-5]\\d)(;(default_config|([01]\\d|2[0-3]):[0-5]\\d-([01]\\d|2[0-3]):[0-5]\\d))*$/</code>. Max : 2000 caractères.
     *
     * @return $this
     */
    public function setImportCreneaux(?string $import_creneaux): static
    {
        if (is_null($import_creneaux)) {
            array_push($this->openAPINullablesSetToNull, 'import_creneaux');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('import_creneaux', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['import_creneaux'] = $import_creneaux;

        return $this;
    }

    /**
     * Gets import_duree
     *
     * @return float|null
     */
    public function getImportDuree(): ?float
    {
        return $this->container['import_duree'];
    }

    /**
     * Sets import_duree
     *
     * @param float|null $import_duree Durée (heures) appliquée à chaque jour du planning type généré, en l'absence de `import_creneaux`. Min : 0. Max : 99999.
     *
     * @return $this
     */
    public function setImportDuree(?float $import_duree): static
    {
        if (is_null($import_duree)) {
            array_push($this->openAPINullablesSetToNull, 'import_duree');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('import_duree', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['import_duree'] = $import_duree;

        return $this;
    }

    /**
     * Gets interval_duree
     *
     * @return float|null
     */
    public function getIntervalDuree(): ?float
    {
        return $this->container['interval_duree'];
    }

    /**
     * Sets interval_duree
     *
     * @param float|null $interval_duree Min : 0. Max : 99999.
     *
     * @return $this
     */
    public function setIntervalDuree(?float $interval_duree): static
    {
        if (is_null($interval_duree)) {
            array_push($this->openAPINullablesSetToNull, 'interval_duree');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('interval_duree', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['interval_duree'] = $interval_duree;

        return $this;
    }

    /**
     * Gets interval_offset
     *
     * @return int|null
     */
    public function getIntervalOffset(): ?int
    {
        return $this->container['interval_offset'];
    }

    /**
     * Sets interval_offset
     *
     * @param int|null $interval_offset Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setIntervalOffset(?int $interval_offset): static
    {
        if (is_null($interval_offset)) {
            array_push($this->openAPINullablesSetToNull, 'interval_offset');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('interval_offset', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['interval_offset'] = $interval_offset;

        return $this;
    }

    /**
     * Gets duree_plage_jours
     *
     * @return int|null
     */
    public function getDureePlageJours(): ?int
    {
        return $this->container['duree_plage_jours'];
    }

    /**
     * Sets duree_plage_jours
     *
     * @param int|null $duree_plage_jours Période, en jours, au plus 3650. Sur un module e-learning asynchrone (`mode_organisation` = `elearning_async`), c'est sa période d'accès, enregistrée telle quelle : absente à la création, vide ou à `0`, elle vaut 1 jour. Sur les autres modules, c'est la période entre le premier et le dernier jour d'un module à planification progressive (`remplissage_progressif`). La planification est progressive dès que `duree_heures` dépasse la durée du planning type. Une période plus courte que l'étendue du planning type (nombre de journées, intervalles compris) renvoie 422, avec ou sans planification progressive ; renvoyer la période actuelle du module reste accepté. Hors planification progressive, une période plus longue est ignorée et la période se déduit du planning type, y compris quand une modification de `duree_heures` ramène le module à la durée de son planning type. Envoyée vide, à `0` sur un planning type vide, ou à `1` au-delà de 10 h de formation sur un planning type d'une journée au plus, elle vaut `duree_heures` divisée par la durée de la journée type de l'OF, arrondie au jour supérieur. Ignorée sur un module composé, dont la période suit ses sous-modules. Min : 0. Max : 3650.
     *
     * @return $this
     */
    public function setDureePlageJours(?int $duree_plage_jours): static
    {
        if (is_null($duree_plage_jours)) {
            array_push($this->openAPINullablesSetToNull, 'duree_plage_jours');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('duree_plage_jours', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['duree_plage_jours'] = $duree_plage_jours;

        return $this;
    }

    /**
     * Gets nb_participants_min
     *
     * @return int|null
     */
    public function getNbParticipantsMin(): ?int
    {
        return $this->container['nb_participants_min'];
    }

    /**
     * Sets nb_participants_min
     *
     * @param int|null $nb_participants_min Nombre minimum de participants. À la création, retombe sur la config de l'OF si absent, et est abaissé au maximum s'il le dépasse. En PATCH, un minimum supérieur au maximum renvoie 422. Ignoré sur un produit hors formation, qui n'a pas de capacité. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setNbParticipantsMin(?int $nb_participants_min): static
    {
        if (is_null($nb_participants_min)) {
            array_push($this->openAPINullablesSetToNull, 'nb_participants_min');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('nb_participants_min', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['nb_participants_min'] = $nb_participants_min;

        return $this;
    }

    /**
     * Gets nb_participants
     *
     * @return int|null
     */
    public function getNbParticipants(): ?int
    {
        return $this->container['nb_participants'];
    }

    /**
     * Sets nb_participants
     *
     * @param int|null $nb_participants Nombre maximum de participants (`0` = illimité). À la création, retombe sur la config de l'OF si absent. Ignoré sur un produit hors formation, qui n'a pas de capacité. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setNbParticipants(?int $nb_participants): static
    {
        if (is_null($nb_participants)) {
            array_push($this->openAPINullablesSetToNull, 'nb_participants');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('nb_participants', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['nb_participants'] = $nb_participants;

        return $this;
    }

    /**
     * Gets prix
     *
     * @return float|null
     */
    public function getPrix(): ?float
    {
        return $this->container['prix'];
    }

    /**
     * Sets prix
     *
     * @param float|null $prix Min : 0. Max : 9999999999.
     *
     * @return $this
     */
    public function setPrix(?float $prix): static
    {
        if (is_null($prix)) {
            array_push($this->openAPINullablesSetToNull, 'prix');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('prix', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['prix'] = $prix;

        return $this;
    }

    /**
     * Gets prix_intra
     *
     * @return float|null
     */
    public function getPrixIntra(): ?float
    {
        return $this->container['prix_intra'];
    }

    /**
     * Sets prix_intra
     *
     * @param float|null $prix_intra Min : 0. Max : 9999999999.
     *
     * @return $this
     */
    public function setPrixIntra(?float $prix_intra): static
    {
        if (is_null($prix_intra)) {
            array_push($this->openAPINullablesSetToNull, 'prix_intra');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('prix_intra', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['prix_intra'] = $prix_intra;

        return $this;
    }

    /**
     * Gets prix_inter_category_1
     *
     * @return float|null
     */
    public function getPrixInterCategory1(): ?float
    {
        return $this->container['prix_inter_category_1'];
    }

    /**
     * Sets prix_inter_category_1
     *
     * @param float|null $prix_inter_category_1 Min : 0. Max : 9999999999.
     *
     * @return $this
     */
    public function setPrixInterCategory1(?float $prix_inter_category_1): static
    {
        if (is_null($prix_inter_category_1)) {
            array_push($this->openAPINullablesSetToNull, 'prix_inter_category_1');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('prix_inter_category_1', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['prix_inter_category_1'] = $prix_inter_category_1;

        return $this;
    }

    /**
     * Gets prix_intra_category_1
     *
     * @return float|null
     */
    public function getPrixIntraCategory1(): ?float
    {
        return $this->container['prix_intra_category_1'];
    }

    /**
     * Sets prix_intra_category_1
     *
     * @param float|null $prix_intra_category_1 Min : 0. Max : 9999999999.
     *
     * @return $this
     */
    public function setPrixIntraCategory1(?float $prix_intra_category_1): static
    {
        if (is_null($prix_intra_category_1)) {
            array_push($this->openAPINullablesSetToNull, 'prix_intra_category_1');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('prix_intra_category_1', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['prix_intra_category_1'] = $prix_intra_category_1;

        return $this;
    }

    /**
     * Gets prix_achat
     *
     * @return float|null
     */
    public function getPrixAchat(): ?float
    {
        return $this->container['prix_achat'];
    }

    /**
     * Sets prix_achat
     *
     * @param float|null $prix_achat Produit hors formation uniquement (ignoré sur une formation) : prix d'achat (HT). Min : 0. Max : 9999999999.
     *
     * @return $this
     */
    public function setPrixAchat(?float $prix_achat): static
    {
        if (is_null($prix_achat)) {
            array_push($this->openAPINullablesSetToNull, 'prix_achat');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('prix_achat', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['prix_achat'] = $prix_achat;

        return $this;
    }

    /**
     * Gets prix_edof
     *
     * @return float|null
     */
    public function getPrixEdof(): ?float
    {
        return $this->container['prix_edof'];
    }

    /**
     * Sets prix_edof
     *
     * @param float|null $prix_edof Prix par défaut pour EDOF (HT). À 0, le prix INTER s'applique. Absent à la création, vaut 0 quand le compte gère le CPF. Min : 0. Max : 99999999.
     *
     * @return $this
     */
    public function setPrixEdof(?float $prix_edof): static
    {
        if (is_null($prix_edof)) {
            array_push($this->openAPINullablesSetToNull, 'prix_edof');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('prix_edof', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['prix_edof'] = $prix_edof;

        return $this;
    }

    /**
     * Gets hors_formation_dates
     *
     * @return bool|null
     */
    public function getHorsFormationDates(): ?bool
    {
        return $this->container['hors_formation_dates'];
    }

    /**
     * Sets hors_formation_dates
     *
     * @param bool|null $hors_formation_dates Produit hors formation uniquement (ignoré sur une formation) : le produit a des dates. `false` par défaut. À `false`, `hors_formation_prix_par_jour` passe à `false`. Ne peut plus être modifié une fois le produit programmé ou intégré à un devis (422).
     *
     * @return $this
     */
    public function setHorsFormationDates(?bool $hors_formation_dates): static
    {
        if (is_null($hors_formation_dates)) {
            array_push($this->openAPINullablesSetToNull, 'hors_formation_dates');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('hors_formation_dates', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['hors_formation_dates'] = $hors_formation_dates;

        return $this;
    }

    /**
     * Gets hors_formation_prix_par_jour
     *
     * @return bool|null
     */
    public function getHorsFormationPrixParJour(): ?bool
    {
        return $this->container['hors_formation_prix_par_jour'];
    }

    /**
     * Sets hors_formation_prix_par_jour
     *
     * @param bool|null $hors_formation_prix_par_jour Produit hors formation uniquement (ignoré sur une formation) : prix exprimé par jour, en INTRA. `false` par défaut. Ne peut plus être modifié une fois le produit programmé ou intégré à un devis (422).
     *
     * @return $this
     */
    public function setHorsFormationPrixParJour(?bool $hors_formation_prix_par_jour): static
    {
        if (is_null($hors_formation_prix_par_jour)) {
            array_push($this->openAPINullablesSetToNull, 'hors_formation_prix_par_jour');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('hors_formation_prix_par_jour', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['hors_formation_prix_par_jour'] = $hors_formation_prix_par_jour;

        return $this;
    }

    /**
     * Gets langue
     *
     * @return string|null
     */
    public function getLangue(): ?string
    {
        return $this->container['langue'];
    }

    /**
     * Sets langue
     *
     * @param string|null $langue Langue de la formation (CPF). Valeurs : `FR` (Français), `EN` (Anglais), `AR` (Arabe), `DE` (Allemand), `BN` (Bengali), `ZH` (Chinois), `DA` (Danois), `ES` (Espagnol), `EL` (Grec moderne), `HE` (Hébreu), `HI` (Hindi), `HU` (Hongrois), `ID` (Indonésien), `RU` (Russe), `IT` (Italien), `JA` (Japonais), `JV` (Javanais), `XX` (Langue des signes), `LA` (Latin), `MS` (Malais), `NL` (Néerlandais), `NO` (Norvégien), `PL` (Polonais), `PA` (Punjabi), `RO` (Roumain), `SV` (Suédois), `CS` (Tchèque), `TR` (Turc), `UK` (Ukrainien), `PT` (Portugais). `FR` par défaut, et quand la valeur est vide.
     *
     * @return $this
     */
    public function setLangue(?string $langue): static
    {
        if (is_null($langue)) {
            array_push($this->openAPINullablesSetToNull, 'langue');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('langue', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getLangueAllowableValues();
        if (!is_null($langue) && !in_array($langue, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'langue', must be one of '%s'",
                    $langue,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['langue'] = $langue;

        return $this;
    }

    /**
     * Gets type_parcours_id
     *
     * @return string|null
     */
    public function getTypeParcoursId(): ?string
    {
        return $this->container['type_parcours_id'];
    }

    /**
     * Sets type_parcours_id
     *
     * @param string|null $type_parcours_id Type de parcours de formation (CPF). Valeurs : `0` (Non défini), `1` (96213 - collectif), `2` (96211 - individualisé), `3` (96212 - modulaire), `4` (96214 - mixte). `0` par défaut.
     *
     * @return $this
     */
    public function setTypeParcoursId(?string $type_parcours_id): static
    {
        if (is_null($type_parcours_id)) {
            array_push($this->openAPINullablesSetToNull, 'type_parcours_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('type_parcours_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getTypeParcoursIdAllowableValues();
        if (!is_null($type_parcours_id) && !in_array($type_parcours_id, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'type_parcours_id', must be one of '%s'",
                    $type_parcours_id,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['type_parcours_id'] = $type_parcours_id;

        return $this;
    }

    /**
     * Gets niveau_entree_id
     *
     * @return string|null
     */
    public function getNiveauEntreeId(): ?string
    {
        return $this->container['niveau_entree_id'];
    }

    /**
     * Sets niveau_entree_id
     *
     * @param string|null $niveau_entree_id Niveau d'entrée (CPF). Valeurs : `9` (NIVEAU 1 (Sans niveau spécifique)), `2` (NIVEAU 2 (Sans diplôme ou diplôme national du Brevet)), `3` (NIVEAU 3 (CAP, BEP...)), `4` (NIVEAU 4 (BAC : BP, BT, bac pro ou techno)), `5` (NIVEAU 5 (BAC+2 : DEUG, BT, DUT...)), `6` (NIVEAU 6 (BAC+3 ou 4 : licence, master 1, maîtrise)), `7` (NIVEAU 7 (BAC+5 : grade master, DEA, DESS, ingénieur...)), `8` (NIVEAU 8 (BAC+8 : doctorat...)). Par défaut : `9` sur une formation quand le CPF est activé sur le compte, `0` (non renseigné) sinon.
     *
     * @return $this
     */
    public function setNiveauEntreeId(?string $niveau_entree_id): static
    {
        if (is_null($niveau_entree_id)) {
            array_push($this->openAPINullablesSetToNull, 'niveau_entree_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('niveau_entree_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getNiveauEntreeIdAllowableValues();
        if (!is_null($niveau_entree_id) && !in_array($niveau_entree_id, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'niveau_entree_id', must be one of '%s'",
                    $niveau_entree_id,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['niveau_entree_id'] = $niveau_entree_id;

        return $this;
    }

    /**
     * Gets objectif_general_id
     *
     * @return string|null
     */
    public function getObjectifGeneralId(): ?string
    {
        return $this->container['objectif_general_id'];
    }

    /**
     * Sets objectif_general_id
     *
     * @param string|null $objectif_general_id Objectif général de la formation (CPF). Valeurs : `0` (Non défini), `2` (Perfectionnement, élargissement des compétences), `4` (Création d'entreprise), `5` (Remise à niveau, maîtrise des savoirs de base, initiation), `6` (Certification), `7` (Professionnalisation), `8` (Préparation à la qualification), `9` ((Re)mobilisation, aide à l'élaboration de projet professionnel). `0` par défaut.
     *
     * @return $this
     */
    public function setObjectifGeneralId(?string $objectif_general_id): static
    {
        if (is_null($objectif_general_id)) {
            array_push($this->openAPINullablesSetToNull, 'objectif_general_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('objectif_general_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getObjectifGeneralIdAllowableValues();
        if (!is_null($objectif_general_id) && !in_array($objectif_general_id, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'objectif_general_id', must be one of '%s'",
                    $objectif_general_id,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['objectif_general_id'] = $objectif_general_id;

        return $this;
    }

    /**
     * Gets frais_certif_inclus
     *
     * @return bool|null
     */
    public function getFraisCertifInclus(): ?bool
    {
        return $this->container['frais_certif_inclus'];
    }

    /**
     * Sets frais_certif_inclus
     *
     * @param bool|null $frais_certif_inclus Frais de passage de la certification inclus dans les frais pédagogiques (CPF). Par défaut : `true` sur une formation quand le CPF est activé sur le compte, `false` sinon.
     *
     * @return $this
     */
    public function setFraisCertifInclus(?bool $frais_certif_inclus): static
    {
        if (is_null($frais_certif_inclus)) {
            array_push($this->openAPINullablesSetToNull, 'frais_certif_inclus');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('frais_certif_inclus', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['frais_certif_inclus'] = $frais_certif_inclus;

        return $this;
    }

    /**
     * Gets frais_anpec
     *
     * @return float|null
     */
    public function getFraisAnpec(): ?float
    {
        return $this->container['frais_anpec'];
    }

    /**
     * Sets frais_anpec
     *
     * @param float|null $frais_anpec Montant des frais additionnels (HT), à renseigner si les frais de certification ne sont pas inclus (CPF). Absent à la création, vaut 0 quand le compte gère le CPF. Min : 0. Max : 9999.
     *
     * @return $this
     */
    public function setFraisAnpec(?float $frais_anpec): static
    {
        if (is_null($frais_anpec)) {
            array_push($this->openAPINullablesSetToNull, 'frais_anpec');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('frais_anpec', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['frais_anpec'] = $frais_anpec;

        return $this;
    }

    /**
     * Gets detail_frais_anpec
     *
     * @return string|null
     */
    public function getDetailFraisAnpec(): ?string
    {
        return $this->container['detail_frais_anpec'];
    }

    /**
     * Sets detail_frais_anpec
     *
     * @param string|null $detail_frais_anpec Détail des frais additionnels (CPF). Max : 65535 caractères.
     *
     * @return $this
     */
    public function setDetailFraisAnpec(?string $detail_frais_anpec): static
    {
        if (is_null($detail_frais_anpec)) {
            array_push($this->openAPINullablesSetToNull, 'detail_frais_anpec');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('detail_frais_anpec', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['detail_frais_anpec'] = $detail_frais_anpec;

        return $this;
    }

    /**
     * Gets satisfaction_evaluable
     *
     * @return bool|null
     */
    public function getSatisfactionEvaluable(): ?bool
    {
        return $this->container['satisfaction_evaluable'];
    }

    /**
     * Sets satisfaction_evaluable
     *
     * @param bool|null $satisfaction_evaluable Module inclus dans la satisfaction. À la création, prend par défaut le réglage du compte, sauf sur un module composé où il vaut `false`. Refusé sur un module composé (422), sauf sa valeur actuelle. Ignoré sur un produit hors formation.
     *
     * @return $this
     */
    public function setSatisfactionEvaluable(?bool $satisfaction_evaluable): static
    {
        if (is_null($satisfaction_evaluable)) {
            array_push($this->openAPINullablesSetToNull, 'satisfaction_evaluable');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('satisfaction_evaluable', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['satisfaction_evaluable'] = $satisfaction_evaluable;

        return $this;
    }

    /**
     * Gets evaluation_evaluable
     *
     * @return bool|null
     */
    public function getEvaluationEvaluable(): ?bool
    {
        return $this->container['evaluation_evaluable'];
    }

    /**
     * Sets evaluation_evaluable
     *
     * @param bool|null $evaluation_evaluable Module inclus dans les évaluations. À la création, prend par défaut le réglage du compte, sauf sur un module composé où il vaut `false`. Refusé sur un module composé (422), sauf sa valeur actuelle. Ignoré sur un produit hors formation.
     *
     * @return $this
     */
    public function setEvaluationEvaluable(?bool $evaluation_evaluable): static
    {
        if (is_null($evaluation_evaluable)) {
            array_push($this->openAPINullablesSetToNull, 'evaluation_evaluable');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('evaluation_evaluable', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['evaluation_evaluable'] = $evaluation_evaluable;

        return $this;
    }

    /**
     * Gets moyenne_satisfaction_init
     *
     * @return int|null
     */
    public function getMoyenneSatisfactionInit(): ?int
    {
        return $this->container['moyenne_satisfaction_init'];
    }

    /**
     * Sets moyenne_satisfaction_init
     *
     * @param int|null $moyenne_satisfaction_init Moyenne de satisfaction initiale, en pourcentage. S'estompe à mesure que l'on s'éloigne de `date_satisfaction_init`. Min : 0. Max : 100.
     *
     * @return $this
     */
    public function setMoyenneSatisfactionInit(?int $moyenne_satisfaction_init): static
    {
        if (is_null($moyenne_satisfaction_init)) {
            array_push($this->openAPINullablesSetToNull, 'moyenne_satisfaction_init');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('moyenne_satisfaction_init', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['moyenne_satisfaction_init'] = $moyenne_satisfaction_init;

        return $this;
    }

    /**
     * Gets ponderation_satisfaction_init
     *
     * @return int|null
     */
    public function getPonderationSatisfactionInit(): ?int
    {
        return $this->container['ponderation_satisfaction_init'];
    }

    /**
     * Sets ponderation_satisfaction_init
     *
     * @param int|null $ponderation_satisfaction_init Nombre d'avis correspondant à `moyenne_satisfaction_init`. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setPonderationSatisfactionInit(?int $ponderation_satisfaction_init): static
    {
        if (is_null($ponderation_satisfaction_init)) {
            array_push($this->openAPINullablesSetToNull, 'ponderation_satisfaction_init');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('ponderation_satisfaction_init', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['ponderation_satisfaction_init'] = $ponderation_satisfaction_init;

        return $this;
    }

    /**
     * Gets date_satisfaction_init
     *
     * @return string|null
     */
    public function getDateSatisfactionInit(): ?string
    {
        return $this->container['date_satisfaction_init'];
    }

    /**
     * Sets date_satisfaction_init
     *
     * @param string|null $date_satisfaction_init Date de compilation de la satisfaction initiale, au format `YYYY-MM-DD`. Doit être une date valide au format <code>YYYY-MM-DD</code>.
     *
     * @return $this
     */
    public function setDateSatisfactionInit(?string $date_satisfaction_init): static
    {
        if (is_null($date_satisfaction_init)) {
            array_push($this->openAPINullablesSetToNull, 'date_satisfaction_init');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_satisfaction_init', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_satisfaction_init'] = $date_satisfaction_init;

        return $this;
    }

    /**
     * Gets taux_reussite_evaluation_init
     *
     * @return int|null
     */
    public function getTauxReussiteEvaluationInit(): ?int
    {
        return $this->container['taux_reussite_evaluation_init'];
    }

    /**
     * Sets taux_reussite_evaluation_init
     *
     * @param int|null $taux_reussite_evaluation_init Taux de réussite initial aux évaluations, en pourcentage. S'estompe à mesure que l'on s'éloigne de `date_evaluation_init`. Min : 0. Max : 100.
     *
     * @return $this
     */
    public function setTauxReussiteEvaluationInit(?int $taux_reussite_evaluation_init): static
    {
        if (is_null($taux_reussite_evaluation_init)) {
            array_push($this->openAPINullablesSetToNull, 'taux_reussite_evaluation_init');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('taux_reussite_evaluation_init', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['taux_reussite_evaluation_init'] = $taux_reussite_evaluation_init;

        return $this;
    }

    /**
     * Gets ponderation_evaluation_init
     *
     * @return int|null
     */
    public function getPonderationEvaluationInit(): ?int
    {
        return $this->container['ponderation_evaluation_init'];
    }

    /**
     * Sets ponderation_evaluation_init
     *
     * @param int|null $ponderation_evaluation_init Nombre d'évaluations correspondant à `taux_reussite_evaluation_init`. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setPonderationEvaluationInit(?int $ponderation_evaluation_init): static
    {
        if (is_null($ponderation_evaluation_init)) {
            array_push($this->openAPINullablesSetToNull, 'ponderation_evaluation_init');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('ponderation_evaluation_init', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['ponderation_evaluation_init'] = $ponderation_evaluation_init;

        return $this;
    }

    /**
     * Gets date_evaluation_init
     *
     * @return string|null
     */
    public function getDateEvaluationInit(): ?string
    {
        return $this->container['date_evaluation_init'];
    }

    /**
     * Sets date_evaluation_init
     *
     * @param string|null $date_evaluation_init Date de compilation du taux de réussite initial, au format `YYYY-MM-DD`. Doit être une date valide au format <code>YYYY-MM-DD</code>.
     *
     * @return $this
     */
    public function setDateEvaluationInit(?string $date_evaluation_init): static
    {
        if (is_null($date_evaluation_init)) {
            array_push($this->openAPINullablesSetToNull, 'date_evaluation_init');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('date_evaluation_init', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['date_evaluation_init'] = $date_evaluation_init;

        return $this;
    }

    /**
     * Gets stripe_catalogue_public_payment_strategy_particulier
     *
     * @return string|null
     */
    public function getStripeCataloguePublicPaymentStrategyParticulier(): ?string
    {
        return $this->container['stripe_catalogue_public_payment_strategy_particulier'];
    }

    /**
     * Sets stripe_catalogue_public_payment_strategy_particulier
     *
     * @param string|null $stripe_catalogue_public_payment_strategy_particulier Paiement en ligne au catalogue public pour les particuliers. Valeurs : `no` (Ne pas autoriser le paiement en ligne), `maybe` (Autoriser le paiement en ligne (non obligatoire)), `yes` (Forcer le paiement en ligne). Vide : réglage par défaut du compte.
     *
     * @return $this
     */
    public function setStripeCataloguePublicPaymentStrategyParticulier(?string $stripe_catalogue_public_payment_strategy_particulier): static
    {
        if (is_null($stripe_catalogue_public_payment_strategy_particulier)) {
            array_push($this->openAPINullablesSetToNull, 'stripe_catalogue_public_payment_strategy_particulier');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('stripe_catalogue_public_payment_strategy_particulier', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getStripeCataloguePublicPaymentStrategyParticulierAllowableValues();
        if (!is_null($stripe_catalogue_public_payment_strategy_particulier) && !in_array($stripe_catalogue_public_payment_strategy_particulier, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'stripe_catalogue_public_payment_strategy_particulier', must be one of '%s'",
                    $stripe_catalogue_public_payment_strategy_particulier,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['stripe_catalogue_public_payment_strategy_particulier'] = $stripe_catalogue_public_payment_strategy_particulier;

        return $this;
    }

    /**
     * Gets stripe_catalogue_public_payment_strategy_entreprise
     *
     * @return string|null
     */
    public function getStripeCataloguePublicPaymentStrategyEntreprise(): ?string
    {
        return $this->container['stripe_catalogue_public_payment_strategy_entreprise'];
    }

    /**
     * Sets stripe_catalogue_public_payment_strategy_entreprise
     *
     * @param string|null $stripe_catalogue_public_payment_strategy_entreprise Paiement en ligne au catalogue public pour les entreprises. Valeurs : `no` (Ne pas autoriser le paiement en ligne), `maybe` (Autoriser le paiement en ligne (non obligatoire)), `yes` (Forcer le paiement en ligne). Vide : réglage par défaut du compte.
     *
     * @return $this
     */
    public function setStripeCataloguePublicPaymentStrategyEntreprise(?string $stripe_catalogue_public_payment_strategy_entreprise): static
    {
        if (is_null($stripe_catalogue_public_payment_strategy_entreprise)) {
            array_push($this->openAPINullablesSetToNull, 'stripe_catalogue_public_payment_strategy_entreprise');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('stripe_catalogue_public_payment_strategy_entreprise', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getStripeCataloguePublicPaymentStrategyEntrepriseAllowableValues();
        if (!is_null($stripe_catalogue_public_payment_strategy_entreprise) && !in_array($stripe_catalogue_public_payment_strategy_entreprise, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'stripe_catalogue_public_payment_strategy_entreprise', must be one of '%s'",
                    $stripe_catalogue_public_payment_strategy_entreprise,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['stripe_catalogue_public_payment_strategy_entreprise'] = $stripe_catalogue_public_payment_strategy_entreprise;

        return $this;
    }

    /**
     * Gets paiement_acompte_cp
     *
     * @return float|null
     */
    public function getPaiementAcompteCp(): ?float
    {
        return $this->container['paiement_acompte_cp'];
    }

    /**
     * Sets paiement_acompte_cp
     *
     * @param float|null $paiement_acompte_cp Pourcentage d'acompte demandé lors du paiement en ligne sur le Catalogue Public, entre 0 et 100. Vide, le module reprend le pourcentage configuré sur le compte. Min : 0. Max : 100.
     *
     * @return $this
     */
    public function setPaiementAcompteCp(?float $paiement_acompte_cp): static
    {
        if (is_null($paiement_acompte_cp)) {
            array_push($this->openAPINullablesSetToNull, 'paiement_acompte_cp');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('paiement_acompte_cp', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['paiement_acompte_cp'] = $paiement_acompte_cp;

        return $this;
    }

    /**
     * Gets id_formateur
     *
     * @return int|null
     */
    public function getIdFormateur(): ?int
    {
        return $this->container['id_formateur'];
    }

    /**
     * Sets id_formateur
     *
     * @param int|null $id_formateur Formateur référent (id). Alternative : `id_externe_formateur`. `null` ou `0` : aucun. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setIdFormateur(?int $id_formateur): static
    {
        if (is_null($id_formateur)) {
            array_push($this->openAPINullablesSetToNull, 'id_formateur');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_formateur', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_formateur'] = $id_formateur;

        return $this;
    }

    /**
     * Gets id_externe_formateur
     *
     * @return string|null
     */
    public function getIdExterneFormateur(): ?string
    {
        return $this->container['id_externe_formateur'];
    }

    /**
     * Sets id_externe_formateur
     *
     * @param string|null $id_externe_formateur Identifiant externe du formateur référent, utilisé si `id_formateur` n'est pas fourni. Max : 191 caractères.
     *
     * @return $this
     */
    public function setIdExterneFormateur(?string $id_externe_formateur): static
    {
        if (is_null($id_externe_formateur)) {
            array_push($this->openAPINullablesSetToNull, 'id_externe_formateur');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_externe_formateur', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_externe_formateur'] = $id_externe_formateur;

        return $this;
    }

    /**
     * Gets id_entreprise_formateur
     *
     * @return int|null
     */
    public function getIdEntrepriseFormateur(): ?int
    {
        return $this->container['id_entreprise_formateur'];
    }

    /**
     * Sets id_entreprise_formateur
     *
     * @param int|null $id_entreprise_formateur Entreprise sous-traitante (doit être un fournisseur accessible sur les centres du module). `null` ou `0` : aucune. Min : 0. Max : 2147483647.
     *
     * @return $this
     */
    public function setIdEntrepriseFormateur(?int $id_entreprise_formateur): static
    {
        if (is_null($id_entreprise_formateur)) {
            array_push($this->openAPINullablesSetToNull, 'id_entreprise_formateur');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_entreprise_formateur', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_entreprise_formateur'] = $id_entreprise_formateur;

        return $this;
    }

    /**
     * Gets formateurs
     *
     * @return string|null
     */
    public function getFormateurs(): ?string
    {
        return $this->container['formateurs'];
    }

    /**
     * Sets formateurs
     *
     * @param string|null $formateurs Liste des formateurs intervenants (ids séparés par virgule). **Remplace** la liste existante. Refusé sur un module composé (422). Max : 2000 caractères.
     *
     * @return $this
     */
    public function setFormateurs(?string $formateurs): static
    {
        if (is_null($formateurs)) {
            array_push($this->openAPINullablesSetToNull, 'formateurs');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('formateurs', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['formateurs'] = $formateurs;

        return $this;
    }

    /**
     * Gets formateurs_ids_externes
     *
     * @return string|null
     */
    public function getFormateursIdsExternes(): ?string
    {
        return $this->container['formateurs_ids_externes'];
    }

    /**
     * Sets formateurs_ids_externes
     *
     * @param string|null $formateurs_ids_externes Liste des formateurs intervenants par identifiant externe (séparés par virgule). Utilisée si `formateurs` n'est pas fourni. Max : 2000 caractères.
     *
     * @return $this
     */
    public function setFormateursIdsExternes(?string $formateurs_ids_externes): static
    {
        if (is_null($formateurs_ids_externes)) {
            array_push($this->openAPINullablesSetToNull, 'formateurs_ids_externes');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('formateurs_ids_externes', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['formateurs_ids_externes'] = $formateurs_ids_externes;

        return $this;
    }

    /**
     * Gets competences_ids
     *
     * @return string|null
     */
    public function getCompetencesIds(): ?string
    {
        return $this->container['competences_ids'];
    }

    /**
     * Sets competences_ids
     *
     * @param string|null $competences_ids Compétences **acquises** (ids de badges séparés par virgule). Sémantique : clé absente = inchangé, clé vide = suppression, valeurs = remplacement. Max : 2000 caractères.
     *
     * @return $this
     */
    public function setCompetencesIds(?string $competences_ids): static
    {
        if (is_null($competences_ids)) {
            array_push($this->openAPINullablesSetToNull, 'competences_ids');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('competences_ids', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['competences_ids'] = $competences_ids;

        return $this;
    }

    /**
     * Gets competences_list
     *
     * @return string|null
     */
    public function getCompetencesList(): ?string
    {
        return $this->container['competences_list'];
    }

    /**
     * Sets competences_list
     *
     * @param string|null $competences_list Compétences **acquises** par intitulé, en liste d'intitulés ou séparées par `;` : les badges sont créés / rapprochés par leur nom. Max : 5000 caractères.
     *
     * @return $this
     */
    public function setCompetencesList(?string $competences_list): static
    {
        if (is_null($competences_list)) {
            array_push($this->openAPINullablesSetToNull, 'competences_list');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('competences_list', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['competences_list'] = $competences_list;

        return $this;
    }

    /**
     * Gets competences_requises_ids
     *
     * @return string|null
     */
    public function getCompetencesRequisesIds(): ?string
    {
        return $this->container['competences_requises_ids'];
    }

    /**
     * Sets competences_requises_ids
     *
     * @param string|null $competences_requises_ids Compétences **requises** (ids de badges séparés par virgule). Même sémantique vide = suppression que `competences_ids`. Max : 2000 caractères.
     *
     * @return $this
     */
    public function setCompetencesRequisesIds(?string $competences_requises_ids): static
    {
        if (is_null($competences_requises_ids)) {
            array_push($this->openAPINullablesSetToNull, 'competences_requises_ids');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('competences_requises_ids', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['competences_requises_ids'] = $competences_requises_ids;

        return $this;
    }

    /**
     * Gets competences_requises
     *
     * @return string|null
     */
    public function getCompetencesRequises(): ?string
    {
        return $this->container['competences_requises'];
    }

    /**
     * Sets competences_requises
     *
     * @param string|null $competences_requises Compétences **requises** par intitulé (séparées par `;`). Max : 5000 caractères.
     *
     * @return $this
     */
    public function setCompetencesRequises(?string $competences_requises): static
    {
        if (is_null($competences_requises)) {
            array_push($this->openAPINullablesSetToNull, 'competences_requises');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('competences_requises', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['competences_requises'] = $competences_requises;

        return $this;
    }

    /**
     * Gets certification_code
     *
     * @return string|null
     */
    public function getCertificationCode(): ?string
    {
        return $this->container['certification_code'];
    }

    /**
     * Sets certification_code
     *
     * @param string|null $certification_code Code complet de la certification (RNCP/RS), quelle que soit l'éligibilité CPF du module. Vide, retire la certification. Sur un compte qui gère le CPF, choisir une nouvelle certification sans envoyer `eligible_cpf` rend le module éligible. Max : 191 caractères.
     *
     * @return $this
     */
    public function setCertificationCode(?string $certification_code): static
    {
        if (is_null($certification_code)) {
            array_push($this->openAPINullablesSetToNull, 'certification_code');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('certification_code', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['certification_code'] = $certification_code;

        return $this;
    }

    /**
     * Gets blocs_competences
     *
     * @return string|null
     */
    public function getBlocsCompetences(): ?string
    {
        return $this->container['blocs_competences'];
    }

    /**
     * Sets blocs_competences
     *
     * @param string|null $blocs_competences Blocs de compétences du module, par code complet séparés par une virgule, parmi ceux de sa certification RNCP (422 sinon, comme sans certification). **Remplace** la sélection ; vide, le module n'a plus de bloc. Sans ce champ, la création et tout changement de certification rattachent tous les blocs de la certification ; une modification qui garde la certification garde les blocs. Max : 5000 caractères.
     *
     * @return $this
     */
    public function setBlocsCompetences(?string $blocs_competences): static
    {
        if (is_null($blocs_competences)) {
            array_push($this->openAPINullablesSetToNull, 'blocs_competences');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('blocs_competences', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['blocs_competences'] = $blocs_competences;

        return $this;
    }

    /**
     * Gets blocs_competences_modifiables
     *
     * @return bool|null
     */
    public function getBlocsCompetencesModifiables(): ?bool
    {
        return $this->container['blocs_competences_modifiables'];
    }

    /**
     * Sets blocs_competences_modifiables
     *
     * @param bool|null $blocs_competences_modifiables Sur EDOF, les blocs de compétences pourront être personnalisés au niveau de chaque dossier. Exige une certification RNCP (422 sinon). `true` par défaut dès que le module a des blocs ; `null` en lecture sans bloc.
     *
     * @return $this
     */
    public function setBlocsCompetencesModifiables(?bool $blocs_competences_modifiables): static
    {
        if (is_null($blocs_competences_modifiables)) {
            array_push($this->openAPINullablesSetToNull, 'blocs_competences_modifiables');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('blocs_competences_modifiables', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['blocs_competences_modifiables'] = $blocs_competences_modifiables;

        return $this;
    }

    /**
     * Gets formacode
     *
     * @return string|null
     */
    public function getFormacode(): ?string
    {
        return $this->container['formacode'];
    }

    /**
     * Sets formacode
     *
     * @param string|null $formacode Formacodes (référentiel Centre Inffo), séparés par une virgule, au plus 5. **Remplace** la liste du module ; vide, la retire. Un formacode inconnu, ou plus de 5, renvoie 422. Max : 191 caractères.
     *
     * @return $this
     */
    public function setFormacode(?string $formacode): static
    {
        if (is_null($formacode)) {
            array_push($this->openAPINullablesSetToNull, 'formacode');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('formacode', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['formacode'] = $formacode;

        return $this;
    }

    /**
     * Gets id_specialite
     *
     * @return string|null
     */
    public function getIdSpecialite(): ?string
    {
        return $this->container['id_specialite'];
    }

    /**
     * Sets id_specialite
     *
     * @param string|null $id_specialite Spécialités NSF, par id séparés par une virgule, au plus 3 (422 au-delà ou sur une spécialité inconnue). Alternative : `specialite_code`. **Remplace** les spécialités du module ; vide, les retire. L'ordre envoyé est conservé.
     *
     * @return $this
     */
    public function setIdSpecialite(?string $id_specialite): static
    {
        if (is_null($id_specialite)) {
            array_push($this->openAPINullablesSetToNull, 'id_specialite');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_specialite', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_specialite'] = $id_specialite;

        return $this;
    }

    /**
     * Gets specialite_code
     *
     * @return string|null
     */
    public function getSpecialiteCode(): ?string
    {
        return $this->container['specialite_code'];
    }

    /**
     * Sets specialite_code
     *
     * @param string|null $specialite_code Codes des spécialités NSF séparés par une virgule, au plus 3, utilisés si `id_specialite` n'est pas fourni. Max : 191 caractères.
     *
     * @return $this
     */
    public function setSpecialiteCode(?string $specialite_code): static
    {
        if (is_null($specialite_code)) {
            array_push($this->openAPINullablesSetToNull, 'specialite_code');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('specialite_code', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['specialite_code'] = $specialite_code;

        return $this;
    }

    /**
     * Gets codes_modalites_admission
     *
     * @return string|null
     */
    public function getCodesModalitesAdmission(): ?string
    {
        return $this->container['codes_modalites_admission'];
    }

    /**
     * Sets codes_modalites_admission
     *
     * @param string|null $codes_modalites_admission Modalités d'admission : clés ou libellés, séparés par `,` ou `;`. Clés valides : 92002, 92003, 92005, 92007, 92009, 99999, 99998. En modification, un module éligible CPF sans modalité reçoit `99999` (sans disposition particulière) ; à la création, il reste sans modalité.
     *
     * @return $this
     */
    public function setCodesModalitesAdmission(?string $codes_modalites_admission): static
    {
        if (is_null($codes_modalites_admission)) {
            array_push($this->openAPINullablesSetToNull, 'codes_modalites_admission');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('codes_modalites_admission', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['codes_modalites_admission'] = $codes_modalites_admission;

        return $this;
    }

    /**
     * Gets concerned_by_passeport_prevention
     *
     * @return bool|null
     */
    public function getConcernedByPasseportPrevention(): ?bool
    {
        return $this->container['concerned_by_passeport_prevention'];
    }

    /**
     * Sets concerned_by_passeport_prevention
     *
     * @param bool|null $concerned_by_passeport_prevention Module concerné par la déclaration au Passeport de prévention : `true` (Oui), `false` (Non) ou `null` (Non renseigné). Comme `type_document_delivre`, `type_jdr`, `nom_jdr` et `mode_obtention_jdr`, exige l'option « Passeport de prévention » sur au moins un centre de formation du compte (422 sinon). Propre à la formation : 422 sur un produit hors formation. À `false` ou `null`, les champs du justificatif de réussite enregistrés sont vidés ; les envoyer renseignés dans la même requête renvoie 422.
     *
     * @return $this
     */
    public function setConcernedByPasseportPrevention(?bool $concerned_by_passeport_prevention): static
    {
        if (is_null($concerned_by_passeport_prevention)) {
            array_push($this->openAPINullablesSetToNull, 'concerned_by_passeport_prevention');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('concerned_by_passeport_prevention', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['concerned_by_passeport_prevention'] = $concerned_by_passeport_prevention;

        return $this;
    }

    /**
     * Gets type_document_delivre
     *
     * @return string|null
     */
    public function getTypeDocumentDelivre(): ?string
    {
        return $this->container['type_document_delivre'];
    }

    /**
     * Sets type_document_delivre
     *
     * @param string|null $type_document_delivre Type de document délivré au Passeport de prévention. Valeurs : `attestation_formation` (Attestation de formation), `justificatif_reussite` (Justificatif de réussite). Un module qui porte une certification RS avec code délivre toujours un justificatif de réussite : `attestation_formation` renvoie alors 422, y compris quand `certification_code` pose cette certification dans la même requête. Un module non concerné délivre une attestation de formation : `justificatif_reussite` y renvoie 422, sauf avec un code RS. Absent à la création, il vaut `justificatif_reussite` avec un code RS, `attestation_formation` sinon. Passer à `attestation_formation` vide `type_jdr`, `nom_jdr` et `mode_obtention_jdr` enregistrés ; les envoyer renseignés dans la même requête renvoie 422. Retirer ou remplacer la certification RS garde le type et les champs du justificatif.
     *
     * @return $this
     */
    public function setTypeDocumentDelivre(?string $type_document_delivre): static
    {
        if (is_null($type_document_delivre)) {
            array_push($this->openAPINullablesSetToNull, 'type_document_delivre');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('type_document_delivre', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getTypeDocumentDelivreAllowableValues();
        if (!is_null($type_document_delivre) && !in_array($type_document_delivre, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'type_document_delivre', must be one of '%s'",
                    $type_document_delivre,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['type_document_delivre'] = $type_document_delivre;

        return $this;
    }

    /**
     * Gets type_jdr
     *
     * @return string|null
     */
    public function getTypeJdr(): ?string
    {
        return $this->container['type_jdr'];
    }

    /**
     * Sets type_jdr
     *
     * @param string|null $type_jdr Type du justificatif de réussite. Valeurs : `DIPLOME` (Diplôme), `TITRE` (Titre), `HABILITATION` (Habilitation), `CERTIFICAT` (Certificat). Obligatoire, comme `nom_jdr`, sur un module concerné qui délivre un justificatif de réussite : une requête qui laisserait le module sans l'un d'eux renvoie 422, y compris quand elle ne les envoie pas (pose d'une certification RS, passage de `concerned_by_passeport_prevention` à `true`). Une modification qui ne change ni les champs du Passeport de prévention ni la certification ne les exige pas. Renseigné sur un module non concerné ou qui délivre une attestation de formation, comme `nom_jdr` et `mode_obtention_jdr`, il renvoie 422.
     *
     * @return $this
     */
    public function setTypeJdr(?string $type_jdr): static
    {
        if (is_null($type_jdr)) {
            array_push($this->openAPINullablesSetToNull, 'type_jdr');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('type_jdr', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getTypeJdrAllowableValues();
        if (!is_null($type_jdr) && !in_array($type_jdr, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'type_jdr', must be one of '%s'",
                    $type_jdr,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['type_jdr'] = $type_jdr;

        return $this;
    }

    /**
     * Gets nom_jdr
     *
     * @return string|null
     */
    public function getNomJdr(): ?string
    {
        return $this->container['nom_jdr'];
    }

    /**
     * Sets nom_jdr
     *
     * @param string|null $nom_jdr Nom du justificatif de réussite. Mêmes règles que `type_jdr`. Max : 255 caractères.
     *
     * @return $this
     */
    public function setNomJdr(?string $nom_jdr): static
    {
        if (is_null($nom_jdr)) {
            array_push($this->openAPINullablesSetToNull, 'nom_jdr');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('nom_jdr', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['nom_jdr'] = $nom_jdr;

        return $this;
    }

    /**
     * Gets mode_obtention_jdr
     *
     * @return string|null
     */
    public function getModeObtentionJdr(): ?string
    {
        return $this->container['mode_obtention_jdr'];
    }

    /**
     * Sets mode_obtention_jdr
     *
     * @param string|null $mode_obtention_jdr Mode d'obtention du justificatif de réussite, facultatif. Valeurs : `PAR_ADMISSION` (Par admission), `PAR_SCORING` (Par notation). Renseigné sur un module non concerné ou qui délivre une attestation de formation, il renvoie 422.
     *
     * @return $this
     */
    public function setModeObtentionJdr(?string $mode_obtention_jdr): static
    {
        if (is_null($mode_obtention_jdr)) {
            array_push($this->openAPINullablesSetToNull, 'mode_obtention_jdr');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('mode_obtention_jdr', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = self::getModeObtentionJdrAllowableValues();
        if (!is_null($mode_obtention_jdr) && !in_array($mode_obtention_jdr, $allowedValues, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'mode_obtention_jdr', must be one of '%s'",
                    $mode_obtention_jdr,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['mode_obtention_jdr'] = $mode_obtention_jdr;

        return $this;
    }

    /**
     * Gets competence_rome_codes
     *
     * @return string[]|null
     */
    public function getCompetenceRomeCodes(): ?array
    {
        return $this->container['competence_rome_codes'];
    }

    /**
     * Sets competence_rome_codes
     *
     * @param string[]|null $competence_rome_codes Compétences ROME du module pour le Passeport de prévention, en tableau de codes (le champ `code` de chaque objet renvoyé par `?include=competences_rome`), au plus 10. **Remplace** la liste du module ; un tableau vide la vide, un champ absent la laisse inchangée. Un code inconnu renvoie 422. Une liste non vide n'est acceptée que sur un module concerné par le Passeport de prévention (`concerned_by_passeport_prevention` à `true`, dans la requête ou déjà sur le module) : elle renvoie 422 sur un module non concerné, sur un produit hors formation et sur un module composé, dont les compétences ROME viennent des sous-modules. La liste est vidée quand le module cesse d'être concerné. Nécessite l'option « Passeport de prévention » sur au moins un centre de formation du compte (422 sinon). Ne doit contenir que des lettres et des chiffres.
     *
     * @return $this
     */
    public function setCompetenceRomeCodes(?array $competence_rome_codes): static
    {
        if (is_null($competence_rome_codes)) {
            throw new InvalidArgumentException('non-nullable competence_rome_codes cannot be null');
        }
        $this->container['competence_rome_codes'] = $competence_rome_codes;

        return $this;
    }

    /**
     * Gets eligible_dpc
     *
     * @return bool|null
     */
    public function getEligibleDpc(): ?bool
    {
        return $this->container['eligible_dpc'];
    }

    /**
     * Sets eligible_dpc
     *
     * @param bool|null $eligible_dpc Éligibilité DPC. Nécessite l'option DPC (sinon 422).
     *
     * @return $this
     */
    public function setEligibleDpc(?bool $eligible_dpc): static
    {
        if (is_null($eligible_dpc)) {
            array_push($this->openAPINullablesSetToNull, 'eligible_dpc');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('eligible_dpc', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['eligible_dpc'] = $eligible_dpc;

        return $this;
    }

    /**
     * Gets orientations_dpc
     *
     * @return string|null
     */
    public function getOrientationsDpc(): ?string
    {
        return $this->container['orientations_dpc'];
    }

    /**
     * Sets orientations_dpc
     *
     * @param string|null $orientations_dpc Orientations DPC (ids d'orientations OGDPC **numériques**, séparés par virgule). **Remplace** la liste existante. Un id inconnu ou non numérique renvoie 422. Nécessite l'option DPC (sinon 422). Max : 2000 caractères.
     *
     * @return $this
     */
    public function setOrientationsDpc(?string $orientations_dpc): static
    {
        if (is_null($orientations_dpc)) {
            array_push($this->openAPINullablesSetToNull, 'orientations_dpc');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('orientations_dpc', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['orientations_dpc'] = $orientations_dpc;

        return $this;
    }

    /**
     * Gets num_programme_dpc
     *
     * @return string|null
     */
    public function getNumProgrammeDpc(): ?string
    {
        return $this->container['num_programme_dpc'];
    }

    /**
     * Sets num_programme_dpc
     *
     * @param string|null $num_programme_dpc Numéro de programme DPC. Nécessite l'option DPC (sinon 422). Max : 191 caractères.
     *
     * @return $this
     */
    public function setNumProgrammeDpc(?string $num_programme_dpc): static
    {
        if (is_null($num_programme_dpc)) {
            array_push($this->openAPINullablesSetToNull, 'num_programme_dpc');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('num_programme_dpc', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['num_programme_dpc'] = $num_programme_dpc;

        return $this;
    }

    /**
     * Gets points_forts
     *
     * @return string|null
     */
    public function getPointsForts(): ?string
    {
        return $this->container['points_forts'];
    }

    /**
     * Sets points_forts
     *
     * @param string|null $points_forts Max : 255 caractères.
     *
     * @return $this
     */
    public function setPointsForts(?string $points_forts): static
    {
        if (is_null($points_forts)) {
            array_push($this->openAPINullablesSetToNull, 'points_forts');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('points_forts', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['points_forts'] = $points_forts;

        return $this;
    }

    /**
     * Gets id_centre_de_formation
     *
     * @return string|null
     */
    public function getIdCentreDeFormation(): ?string
    {
        return $this->container['id_centre_de_formation'];
    }

    /**
     * Sets id_centre_de_formation
     *
     * @param string|null $id_centre_de_formation Centre(s) de formation : id unique, liste d'ids séparés par virgule, ou tableau. Les centres inconnus ou désactivés renvoient 422. Sans effet sur un OF mono-centre.
     *
     * @return $this
     */
    public function setIdCentreDeFormation(?string $id_centre_de_formation): static
    {
        if (is_null($id_centre_de_formation)) {
            array_push($this->openAPINullablesSetToNull, 'id_centre_de_formation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_centre_de_formation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_centre_de_formation'] = $id_centre_de_formation;

        return $this;
    }

    /**
     * Gets modules_inclues_ids
     *
     * @return string|null
     */
    public function getModulesIncluesIds(): ?string
    {
        return $this->container['modules_inclues_ids'];
    }

    /**
     * Sets modules_inclues_ids
     *
     * @param string|null $modules_inclues_ids Sous-modules par id (séparés par virgule). Mêmes règles que `modules_inclues_ids_externes`, qu'il remplace pour désigner les sous-modules par leur id ; les deux champs ne peuvent pas être envoyés ensemble (422). Max : 5000 caractères.
     *
     * @return $this
     */
    public function setModulesIncluesIds(?string $modules_inclues_ids): static
    {
        if (is_null($modules_inclues_ids)) {
            array_push($this->openAPINullablesSetToNull, 'modules_inclues_ids');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('modules_inclues_ids', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['modules_inclues_ids'] = $modules_inclues_ids;

        return $this;
    }

    /**
     * Gets modules_inclues_ids_externes
     *
     * @return string|null
     */
    public function getModulesIncluesIdsExternes(): ?string
    {
        return $this->container['modules_inclues_ids_externes'];
    }

    /**
     * Sets modules_inclues_ids_externes
     *
     * @param string|null $modules_inclues_ids_externes Sous-modules par identifiant externe (séparés par virgule). Rend le module **maître** et **recalcule automatiquement** `mode_organisation`, les durées, le `planning_type` et la capacité — les valeurs de ces champs envoyées dans la même requête sont **ignorées**. Au moins deux sous-modules, tous de type Formation, ni maîtres ni le module lui-même (422 sinon). En modification, le statut composé ne change pas (422) : sur un module composé, la liste remplace ses sous-modules et ne peut pas être vide ; un module simple ne peut pas en recevoir. Sur un module composé, `satisfaction_evaluable`, `evaluation_evaluable`, les valeurs initiales de satisfaction et d'évaluation (`*_init`), `duree_de_validite`, `competences_ids` et `competences_list` renvoient 422, sauf leur valeur actuelle renvoyée telle quelle. Max : 5000 caractères.
     *
     * @return $this
     */
    public function setModulesIncluesIdsExternes(?string $modules_inclues_ids_externes): static
    {
        if (is_null($modules_inclues_ids_externes)) {
            array_push($this->openAPINullablesSetToNull, 'modules_inclues_ids_externes');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('modules_inclues_ids_externes', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['modules_inclues_ids_externes'] = $modules_inclues_ids_externes;

        return $this;
    }

    /**
     * Gets description
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->container['description'];
    }

    /**
     * Sets description
     *
     * @param string|null $description 
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        if (is_null($description)) {
            array_push($this->openAPINullablesSetToNull, 'description');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('description', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['description'] = $description;

        return $this;
    }

    /**
     * Gets objectif
     *
     * @return string|null
     */
    public function getObjectif(): ?string
    {
        return $this->container['objectif'];
    }

    /**
     * Sets objectif
     *
     * @param string|null $objectif 
     *
     * @return $this
     */
    public function setObjectif(?string $objectif): static
    {
        if (is_null($objectif)) {
            array_push($this->openAPINullablesSetToNull, 'objectif');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('objectif', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['objectif'] = $objectif;

        return $this;
    }

    /**
     * Gets modalites_pedagogiques
     *
     * @return string|null
     */
    public function getModalitesPedagogiques(): ?string
    {
        return $this->container['modalites_pedagogiques'];
    }

    /**
     * Sets modalites_pedagogiques
     *
     * @param string|null $modalites_pedagogiques 
     *
     * @return $this
     */
    public function setModalitesPedagogiques(?string $modalites_pedagogiques): static
    {
        if (is_null($modalites_pedagogiques)) {
            array_push($this->openAPINullablesSetToNull, 'modalites_pedagogiques');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('modalites_pedagogiques', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['modalites_pedagogiques'] = $modalites_pedagogiques;

        return $this;
    }

    /**
     * Gets type_reconnaissance
     *
     * @return string|null
     */
    public function getTypeReconnaissance(): ?string
    {
        return $this->container['type_reconnaissance'];
    }

    /**
     * Sets type_reconnaissance
     *
     * @param string|null $type_reconnaissance Type de reconnaissance de la formation délivrée (HTML). Propre à la formation : 422 sur un produit hors formation.
     *
     * @return $this
     */
    public function setTypeReconnaissance(?string $type_reconnaissance): static
    {
        if (is_null($type_reconnaissance)) {
            array_push($this->openAPINullablesSetToNull, 'type_reconnaissance');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('type_reconnaissance', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['type_reconnaissance'] = $type_reconnaissance;

        return $this;
    }

    /**
     * Gets indicateurs_resultat
     *
     * @return string|null
     */
    public function getIndicateursResultat(): ?string
    {
        return $this->container['indicateurs_resultat'];
    }

    /**
     * Sets indicateurs_resultat
     *
     * @param string|null $indicateurs_resultat Indicateurs de résultat et leurs modalités de calcul (HTML). Propre à la formation : 422 sur un produit hors formation.
     *
     * @return $this
     */
    public function setIndicateursResultat(?string $indicateurs_resultat): static
    {
        if (is_null($indicateurs_resultat)) {
            array_push($this->openAPINullablesSetToNull, 'indicateurs_resultat');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('indicateurs_resultat', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['indicateurs_resultat'] = $indicateurs_resultat;

        return $this;
    }

    /**
     * Gets moyens_supports_pedagogiques
     *
     * @return string|null
     */
    public function getMoyensSupportsPedagogiques(): ?string
    {
        return $this->container['moyens_supports_pedagogiques'];
    }

    /**
     * Sets moyens_supports_pedagogiques
     *
     * @param string|null $moyens_supports_pedagogiques 
     *
     * @return $this
     */
    public function setMoyensSupportsPedagogiques(?string $moyens_supports_pedagogiques): static
    {
        if (is_null($moyens_supports_pedagogiques)) {
            array_push($this->openAPINullablesSetToNull, 'moyens_supports_pedagogiques');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('moyens_supports_pedagogiques', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['moyens_supports_pedagogiques'] = $moyens_supports_pedagogiques;

        return $this;
    }

    /**
     * Gets public_vise
     *
     * @return string|null
     */
    public function getPublicVise(): ?string
    {
        return $this->container['public_vise'];
    }

    /**
     * Sets public_vise
     *
     * @param string|null $public_vise 
     *
     * @return $this
     */
    public function setPublicVise(?string $public_vise): static
    {
        if (is_null($public_vise)) {
            array_push($this->openAPINullablesSetToNull, 'public_vise');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('public_vise', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['public_vise'] = $public_vise;

        return $this;
    }

    /**
     * Gets pre_requis
     *
     * @return string|null
     */
    public function getPreRequis(): ?string
    {
        return $this->container['pre_requis'];
    }

    /**
     * Sets pre_requis
     *
     * @param string|null $pre_requis 
     *
     * @return $this
     */
    public function setPreRequis(?string $pre_requis): static
    {
        if (is_null($pre_requis)) {
            array_push($this->openAPINullablesSetToNull, 'pre_requis');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('pre_requis', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['pre_requis'] = $pre_requis;

        return $this;
    }

    /**
     * Gets infos_admission
     *
     * @return string|null
     */
    public function getInfosAdmission(): ?string
    {
        return $this->container['infos_admission'];
    }

    /**
     * Sets infos_admission
     *
     * @param string|null $infos_admission 
     *
     * @return $this
     */
    public function setInfosAdmission(?string $infos_admission): static
    {
        if (is_null($infos_admission)) {
            array_push($this->openAPINullablesSetToNull, 'infos_admission');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('infos_admission', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['infos_admission'] = $infos_admission;

        return $this;
    }

    /**
     * Gets modalites_devaluation
     *
     * @return string|null
     */
    public function getModalitesDevaluation(): ?string
    {
        return $this->container['modalites_devaluation'];
    }

    /**
     * Sets modalites_devaluation
     *
     * @param string|null $modalites_devaluation 
     *
     * @return $this
     */
    public function setModalitesDevaluation(?string $modalites_devaluation): static
    {
        if (is_null($modalites_devaluation)) {
            array_push($this->openAPINullablesSetToNull, 'modalites_devaluation');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('modalites_devaluation', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['modalites_devaluation'] = $modalites_devaluation;

        return $this;
    }

    /**
     * Gets accessibilite
     *
     * @return string|null
     */
    public function getAccessibilite(): ?string
    {
        return $this->container['accessibilite'];
    }

    /**
     * Sets accessibilite
     *
     * @param string|null $accessibilite 
     *
     * @return $this
     */
    public function setAccessibilite(?string $accessibilite): static
    {
        if (is_null($accessibilite)) {
            array_push($this->openAPINullablesSetToNull, 'accessibilite');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('accessibilite', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['accessibilite'] = $accessibilite;

        return $this;
    }

    /**
     * Gets profil_formateurs
     *
     * @return string|null
     */
    public function getProfilFormateurs(): ?string
    {
        return $this->container['profil_formateurs'];
    }

    /**
     * Sets profil_formateurs
     *
     * @param string|null $profil_formateurs 
     *
     * @return $this
     */
    public function setProfilFormateurs(?string $profil_formateurs): static
    {
        if (is_null($profil_formateurs)) {
            array_push($this->openAPINullablesSetToNull, 'profil_formateurs');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('profil_formateurs', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['profil_formateurs'] = $profil_formateurs;

        return $this;
    }

    /**
     * Gets stripe_catalogue_public_module_help_text_particulier
     *
     * @return string|null
     */
    public function getStripeCataloguePublicModuleHelpTextParticulier(): ?string
    {
        return $this->container['stripe_catalogue_public_module_help_text_particulier'];
    }

    /**
     * Sets stripe_catalogue_public_module_help_text_particulier
     *
     * @param string|null $stripe_catalogue_public_module_help_text_particulier Texte d'information sur le paiement en ligne des particuliers, propre à ce module.
     *
     * @return $this
     */
    public function setStripeCataloguePublicModuleHelpTextParticulier(?string $stripe_catalogue_public_module_help_text_particulier): static
    {
        if (is_null($stripe_catalogue_public_module_help_text_particulier)) {
            array_push($this->openAPINullablesSetToNull, 'stripe_catalogue_public_module_help_text_particulier');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('stripe_catalogue_public_module_help_text_particulier', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['stripe_catalogue_public_module_help_text_particulier'] = $stripe_catalogue_public_module_help_text_particulier;

        return $this;
    }

    /**
     * Gets stripe_catalogue_public_module_help_text_entreprise
     *
     * @return string|null
     */
    public function getStripeCataloguePublicModuleHelpTextEntreprise(): ?string
    {
        return $this->container['stripe_catalogue_public_module_help_text_entreprise'];
    }

    /**
     * Sets stripe_catalogue_public_module_help_text_entreprise
     *
     * @param string|null $stripe_catalogue_public_module_help_text_entreprise Texte d'information sur le paiement en ligne des entreprises, propre à ce module.
     *
     * @return $this
     */
    public function setStripeCataloguePublicModuleHelpTextEntreprise(?string $stripe_catalogue_public_module_help_text_entreprise): static
    {
        if (is_null($stripe_catalogue_public_module_help_text_entreprise)) {
            array_push($this->openAPINullablesSetToNull, 'stripe_catalogue_public_module_help_text_entreprise');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('stripe_catalogue_public_module_help_text_entreprise', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['stripe_catalogue_public_module_help_text_entreprise'] = $stripe_catalogue_public_module_help_text_entreprise;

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


