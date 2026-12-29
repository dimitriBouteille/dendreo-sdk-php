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
 * Module Class Doc Comment
 *
 * Generated from the Dendreo OpenAPI specification, do not edit manually.
 *
 * @description Les champs additionnels du compte sont ajoutés à la ressource, sous leur nom de champ.
 * @package  Dbout\DendreoSdk
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class Module implements ModelInterface, ArrayAccess, JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static string $openAPIModelName = 'Module';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var array<string, string>
      */
    protected static array $openAPITypes = [
        'id' => 'int',
        'id_externe' => 'string',
        'intitule' => 'string',
        'intitule_court' => 'string',
        'slug' => 'string',
        'color' => 'string',
        'color_adf_par_defaut' => 'string',
        'numero' => 'int',
        'numero_complet' => 'string',
        'numero_perso' => 'string',
        'numero_comptable' => 'string',
        'code_analytique' => 'string',
        'id_categorie_produit' => 'int',
        'id_categorie_module' => 'int',
        'mode_organisation' => 'string',
        'catalogue' => 'bool',
        'catalogue_order' => 'string',
        'catalogue_limited_visibility' => 'bool',
        'nouveaute' => 'bool',
        'mention_a_partir_de' => 'bool',
        'include_in_bpf' => 'bool',
        'global_visible' => 'bool',
        'auto_validate_inscriptions' => 'string',
        'objectif_par_defaut' => 'string',
        'id_responsable' => 'int',
        'duree_heures' => 'int',
        'duree_jours' => 'int',
        'duree_de_validite' => 'string',
        'duree_planning_type' => 'string',
        'duree_plage_jours' => 'string',
        'remplissage_progressif' => 'bool',
        'planning_type' => '\Dbout\DendreoSdk\Model\ModulePlanningTypeInner[]',
        'hors_formation_dates' => 'bool',
        'hors_formation_prix_par_jour' => 'bool',
        'nb_participants_min' => 'int',
        'nb_participants' => 'int',
        'prix' => 'int',
        'prix_intra' => 'int',
        'prix_inter_category_1' => 'string',
        'prix_intra_category_1' => 'string',
        'prix_achat' => 'int',
        'id_formateur' => 'int',
        'id_entreprise_formateur' => 'int',
        'id_salle_de_formation' => 'int',
        'code_cpf_id' => 'int',
        'code_certification_id' => 'int',
        'code_certifinfo' => 'string',
        'is_master_module' => 'bool',
        'id_formacode' => 'int',
        'id_specialite' => 'int',
        'satisfaction_evaluable' => 'bool',
        'evaluation_evaluable' => 'bool',
        'cache_note_moyenne' => 'bool',
        'cache_taux_reussite' => 'bool',
        'moyenne_satisfaction_init' => 'string',
        'ponderation_satisfaction_init' => 'string',
        'date_satisfaction_init' => 'string',
        'taux_reussite_evaluation_init' => 'string',
        'ponderation_evaluation_init' => 'string',
        'date_evaluation_init' => 'string',
        'description' => 'string',
        'description_meta' => 'string',
        'objectif' => 'string',
        'public_vise' => 'string',
        'pre_requis' => 'string',
        'profil_formateurs' => 'string',
        'modalites_pedagogiques' => 'string',
        'type_reconnaissance' => 'string',
        'indicateurs_resultat' => 'string',
        'moyens_supports_pedagogiques' => 'string',
        'modalites_devaluation' => 'string',
        'infos_admission' => 'string',
        'accessibilite' => 'string',
        'points_forts' => 'string',
        'commentaires_devis' => 'string',
        'infos_adf' => 'string',
        'stripe_catalogue_public_payment_strategy_particulier' => 'string',
        'stripe_catalogue_public_module_help_text_particulier' => 'string',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'string',
        'stripe_catalogue_public_module_help_text_entreprise' => 'string',
        'paiement_acompte_cp' => 'string',
        'dokeos_training_id' => 'int',
        'lmsuniversel_training_id' => 'int',
        'tslearning_path_id' => 'int',
        'tslearning_group_id' => 'int',
        'riseup_course_id' => 'int',
        'riseup_group_id' => 'int',
        'moodle_course_id' => 'int',
        'thinkific_course_id' => 'int',
        'lms_custom_url' => 'string',
        'visuel_url' => 'string',
        'document_presentation_url' => 'string',
        'public_url_catalogue' => 'string',
        'doc_type_catalogue_url' => 'string',
        'competences_list' => 'mixed[]',
        'certification_complete_code' => 'string',
        'blocs_competences_modifiables' => 'bool',
        'moyenne_satisfaction' => 'string',
        'satisfaction_nb_avis' => 'string',
        'satisfaction_nb_total' => 'string',
        'taux_reponse' => 'int',
        'taux_reussite' => 'string',
        'modules_inclus' => 'mixed[]',
        'eligible_cpf' => 'bool',
        'prix_edof' => 'float',
        'frais_certif_inclus' => 'bool',
        'frais_anpec' => 'float',
        'detail_frais_anpec' => 'string',
        'langue' => 'string',
        'objectif_general_id' => 'int',
        'niveau_entree_id' => 'int',
        'type_parcours_id' => 'int',
        'codes_modalites_admission' => 'string[]',
        'created_at' => '\DateTime',
        'id_add' => 'int',
        'updated_at' => '\DateTime',
        'id_edit' => 'int',
        'deleted_at' => '\DateTime',
        'id_delete' => 'int',
        'centres' => '\Dbout\DendreoSdk\Model\CentresDeFormation[]',
        'concerned_by_passeport_prevention' => 'bool',
        'type_document_delivre' => 'string',
        'type_jdr' => 'string',
        'nom_jdr' => 'string',
        'mode_obtention_jdr' => 'string',
        'competences_rome' => '\Dbout\DendreoSdk\Model\CompetenceRome[]'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var array<string, string|null>
      */
    protected static array $openAPIFormats = [
        'id' => null,
        'id_externe' => null,
        'intitule' => null,
        'intitule_court' => null,
        'slug' => null,
        'color' => null,
        'color_adf_par_defaut' => null,
        'numero' => null,
        'numero_complet' => null,
        'numero_perso' => null,
        'numero_comptable' => null,
        'code_analytique' => null,
        'id_categorie_produit' => null,
        'id_categorie_module' => null,
        'mode_organisation' => null,
        'catalogue' => null,
        'catalogue_order' => null,
        'catalogue_limited_visibility' => null,
        'nouveaute' => null,
        'mention_a_partir_de' => null,
        'include_in_bpf' => null,
        'global_visible' => null,
        'auto_validate_inscriptions' => null,
        'objectif_par_defaut' => null,
        'id_responsable' => null,
        'duree_heures' => null,
        'duree_jours' => null,
        'duree_de_validite' => null,
        'duree_planning_type' => null,
        'duree_plage_jours' => null,
        'remplissage_progressif' => null,
        'planning_type' => null,
        'hors_formation_dates' => null,
        'hors_formation_prix_par_jour' => null,
        'nb_participants_min' => null,
        'nb_participants' => null,
        'prix' => null,
        'prix_intra' => null,
        'prix_inter_category_1' => null,
        'prix_intra_category_1' => null,
        'prix_achat' => null,
        'id_formateur' => null,
        'id_entreprise_formateur' => null,
        'id_salle_de_formation' => null,
        'code_cpf_id' => null,
        'code_certification_id' => null,
        'code_certifinfo' => null,
        'is_master_module' => null,
        'id_formacode' => null,
        'id_specialite' => null,
        'satisfaction_evaluable' => null,
        'evaluation_evaluable' => null,
        'cache_note_moyenne' => null,
        'cache_taux_reussite' => null,
        'moyenne_satisfaction_init' => null,
        'ponderation_satisfaction_init' => null,
        'date_satisfaction_init' => null,
        'taux_reussite_evaluation_init' => null,
        'ponderation_evaluation_init' => null,
        'date_evaluation_init' => null,
        'description' => null,
        'description_meta' => null,
        'objectif' => null,
        'public_vise' => null,
        'pre_requis' => null,
        'profil_formateurs' => null,
        'modalites_pedagogiques' => null,
        'type_reconnaissance' => null,
        'indicateurs_resultat' => null,
        'moyens_supports_pedagogiques' => null,
        'modalites_devaluation' => null,
        'infos_admission' => null,
        'accessibilite' => null,
        'points_forts' => null,
        'commentaires_devis' => null,
        'infos_adf' => null,
        'stripe_catalogue_public_payment_strategy_particulier' => null,
        'stripe_catalogue_public_module_help_text_particulier' => null,
        'stripe_catalogue_public_payment_strategy_entreprise' => null,
        'stripe_catalogue_public_module_help_text_entreprise' => null,
        'paiement_acompte_cp' => null,
        'dokeos_training_id' => null,
        'lmsuniversel_training_id' => null,
        'tslearning_path_id' => null,
        'tslearning_group_id' => null,
        'riseup_course_id' => null,
        'riseup_group_id' => null,
        'moodle_course_id' => null,
        'thinkific_course_id' => null,
        'lms_custom_url' => null,
        'visuel_url' => null,
        'document_presentation_url' => null,
        'public_url_catalogue' => null,
        'doc_type_catalogue_url' => null,
        'competences_list' => null,
        'certification_complete_code' => null,
        'blocs_competences_modifiables' => null,
        'moyenne_satisfaction' => null,
        'satisfaction_nb_avis' => null,
        'satisfaction_nb_total' => null,
        'taux_reponse' => null,
        'taux_reussite' => null,
        'modules_inclus' => null,
        'eligible_cpf' => null,
        'prix_edof' => null,
        'frais_certif_inclus' => null,
        'frais_anpec' => null,
        'detail_frais_anpec' => null,
        'langue' => null,
        'objectif_general_id' => null,
        'niveau_entree_id' => null,
        'type_parcours_id' => null,
        'codes_modalites_admission' => null,
        'created_at' => 'date-time',
        'id_add' => null,
        'updated_at' => 'date-time',
        'id_edit' => null,
        'deleted_at' => 'date-time',
        'id_delete' => null,
        'centres' => null,
        'concerned_by_passeport_prevention' => null,
        'type_document_delivre' => null,
        'type_jdr' => null,
        'nom_jdr' => null,
        'mode_obtention_jdr' => null,
        'competences_rome' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var array<string, bool>
      */
    protected static array $openAPINullables = [
        'id' => true,
        'id_externe' => true,
        'intitule' => false,
        'intitule_court' => false,
        'slug' => false,
        'color' => true,
        'color_adf_par_defaut' => true,
        'numero' => false,
        'numero_complet' => false,
        'numero_perso' => true,
        'numero_comptable' => true,
        'code_analytique' => true,
        'id_categorie_produit' => false,
        'id_categorie_module' => true,
        'mode_organisation' => false,
        'catalogue' => false,
        'catalogue_order' => true,
        'catalogue_limited_visibility' => false,
        'nouveaute' => false,
        'mention_a_partir_de' => false,
        'include_in_bpf' => false,
        'global_visible' => false,
        'auto_validate_inscriptions' => true,
        'objectif_par_defaut' => true,
        'id_responsable' => true,
        'duree_heures' => false,
        'duree_jours' => false,
        'duree_de_validite' => true,
        'duree_planning_type' => true,
        'duree_plage_jours' => true,
        'remplissage_progressif' => false,
        'planning_type' => false,
        'hors_formation_dates' => false,
        'hors_formation_prix_par_jour' => false,
        'nb_participants_min' => false,
        'nb_participants' => false,
        'prix' => false,
        'prix_intra' => false,
        'prix_inter_category_1' => true,
        'prix_intra_category_1' => true,
        'prix_achat' => false,
        'id_formateur' => true,
        'id_entreprise_formateur' => true,
        'id_salle_de_formation' => true,
        'code_cpf_id' => true,
        'code_certification_id' => true,
        'code_certifinfo' => true,
        'is_master_module' => false,
        'id_formacode' => true,
        'id_specialite' => true,
        'satisfaction_evaluable' => false,
        'evaluation_evaluable' => false,
        'cache_note_moyenne' => false,
        'cache_taux_reussite' => false,
        'moyenne_satisfaction_init' => true,
        'ponderation_satisfaction_init' => true,
        'date_satisfaction_init' => true,
        'taux_reussite_evaluation_init' => true,
        'ponderation_evaluation_init' => true,
        'date_evaluation_init' => true,
        'description' => false,
        'description_meta' => true,
        'objectif' => true,
        'public_vise' => true,
        'pre_requis' => true,
        'profil_formateurs' => true,
        'modalites_pedagogiques' => true,
        'type_reconnaissance' => true,
        'indicateurs_resultat' => true,
        'moyens_supports_pedagogiques' => true,
        'modalites_devaluation' => true,
        'infos_admission' => true,
        'accessibilite' => true,
        'points_forts' => true,
        'commentaires_devis' => true,
        'infos_adf' => true,
        'stripe_catalogue_public_payment_strategy_particulier' => true,
        'stripe_catalogue_public_module_help_text_particulier' => true,
        'stripe_catalogue_public_payment_strategy_entreprise' => true,
        'stripe_catalogue_public_module_help_text_entreprise' => true,
        'paiement_acompte_cp' => true,
        'dokeos_training_id' => true,
        'lmsuniversel_training_id' => true,
        'tslearning_path_id' => true,
        'tslearning_group_id' => true,
        'riseup_course_id' => true,
        'riseup_group_id' => true,
        'moodle_course_id' => true,
        'thinkific_course_id' => true,
        'lms_custom_url' => true,
        'visuel_url' => true,
        'document_presentation_url' => true,
        'public_url_catalogue' => true,
        'doc_type_catalogue_url' => true,
        'competences_list' => false,
        'certification_complete_code' => true,
        'blocs_competences_modifiables' => true,
        'moyenne_satisfaction' => true,
        'satisfaction_nb_avis' => true,
        'satisfaction_nb_total' => true,
        'taux_reponse' => false,
        'taux_reussite' => true,
        'modules_inclus' => false,
        'eligible_cpf' => false,
        'prix_edof' => true,
        'frais_certif_inclus' => false,
        'frais_anpec' => true,
        'detail_frais_anpec' => true,
        'langue' => true,
        'objectif_general_id' => true,
        'niveau_entree_id' => true,
        'type_parcours_id' => true,
        'codes_modalites_admission' => true,
        'created_at' => true,
        'id_add' => true,
        'updated_at' => true,
        'id_edit' => true,
        'deleted_at' => true,
        'id_delete' => true,
        'centres' => false,
        'concerned_by_passeport_prevention' => true,
        'type_document_delivre' => false,
        'type_jdr' => true,
        'nom_jdr' => true,
        'mode_obtention_jdr' => true,
        'competences_rome' => false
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
        'id_externe' => 'id_externe',
        'intitule' => 'intitule',
        'intitule_court' => 'intitule_court',
        'slug' => 'slug',
        'color' => 'color',
        'color_adf_par_defaut' => 'color_adf_par_defaut',
        'numero' => 'numero',
        'numero_complet' => 'numero_complet',
        'numero_perso' => 'numero_perso',
        'numero_comptable' => 'numero_comptable',
        'code_analytique' => 'code_analytique',
        'id_categorie_produit' => 'id_categorie_produit',
        'id_categorie_module' => 'id_categorie_module',
        'mode_organisation' => 'mode_organisation',
        'catalogue' => 'catalogue',
        'catalogue_order' => 'catalogue_order',
        'catalogue_limited_visibility' => 'catalogue_limited_visibility',
        'nouveaute' => 'nouveaute',
        'mention_a_partir_de' => 'mention_a_partir_de',
        'include_in_bpf' => 'include_in_bpf',
        'global_visible' => 'global_visible',
        'auto_validate_inscriptions' => 'auto_validate_inscriptions',
        'objectif_par_defaut' => 'objectif_par_defaut',
        'id_responsable' => 'id_responsable',
        'duree_heures' => 'duree_heures',
        'duree_jours' => 'duree_jours',
        'duree_de_validite' => 'duree_de_validite',
        'duree_planning_type' => 'duree_planning_type',
        'duree_plage_jours' => 'duree_plage_jours',
        'remplissage_progressif' => 'remplissage_progressif',
        'planning_type' => 'planning_type',
        'hors_formation_dates' => 'hors_formation_dates',
        'hors_formation_prix_par_jour' => 'hors_formation_prix_par_jour',
        'nb_participants_min' => 'nb_participants_min',
        'nb_participants' => 'nb_participants',
        'prix' => 'prix',
        'prix_intra' => 'prix_intra',
        'prix_inter_category_1' => 'prix_inter_category_1',
        'prix_intra_category_1' => 'prix_intra_category_1',
        'prix_achat' => 'prix_achat',
        'id_formateur' => 'id_formateur',
        'id_entreprise_formateur' => 'id_entreprise_formateur',
        'id_salle_de_formation' => 'id_salle_de_formation',
        'code_cpf_id' => 'code_cpf_id',
        'code_certification_id' => 'code_certification_id',
        'code_certifinfo' => 'code_certifinfo',
        'is_master_module' => 'is_master_module',
        'id_formacode' => 'id_formacode',
        'id_specialite' => 'id_specialite',
        'satisfaction_evaluable' => 'satisfaction_evaluable',
        'evaluation_evaluable' => 'evaluation_evaluable',
        'cache_note_moyenne' => 'cache_note_moyenne',
        'cache_taux_reussite' => 'cache_taux_reussite',
        'moyenne_satisfaction_init' => 'moyenne_satisfaction_init',
        'ponderation_satisfaction_init' => 'ponderation_satisfaction_init',
        'date_satisfaction_init' => 'date_satisfaction_init',
        'taux_reussite_evaluation_init' => 'taux_reussite_evaluation_init',
        'ponderation_evaluation_init' => 'ponderation_evaluation_init',
        'date_evaluation_init' => 'date_evaluation_init',
        'description' => 'description',
        'description_meta' => 'description_meta',
        'objectif' => 'objectif',
        'public_vise' => 'public_vise',
        'pre_requis' => 'pre_requis',
        'profil_formateurs' => 'profil_formateurs',
        'modalites_pedagogiques' => 'modalites_pedagogiques',
        'type_reconnaissance' => 'type_reconnaissance',
        'indicateurs_resultat' => 'indicateurs_resultat',
        'moyens_supports_pedagogiques' => 'moyens_supports_pedagogiques',
        'modalites_devaluation' => 'modalites_devaluation',
        'infos_admission' => 'infos_admission',
        'accessibilite' => 'accessibilite',
        'points_forts' => 'points_forts',
        'commentaires_devis' => 'commentaires_devis',
        'infos_adf' => 'infos_adf',
        'stripe_catalogue_public_payment_strategy_particulier' => 'stripe_catalogue_public_payment_strategy_particulier',
        'stripe_catalogue_public_module_help_text_particulier' => 'stripe_catalogue_public_module_help_text_particulier',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'stripe_catalogue_public_payment_strategy_entreprise',
        'stripe_catalogue_public_module_help_text_entreprise' => 'stripe_catalogue_public_module_help_text_entreprise',
        'paiement_acompte_cp' => 'paiement_acompte_cp',
        'dokeos_training_id' => 'dokeos_training_id',
        'lmsuniversel_training_id' => 'lmsuniversel_training_id',
        'tslearning_path_id' => 'tslearning_path_id',
        'tslearning_group_id' => 'tslearning_group_id',
        'riseup_course_id' => 'riseup_course_id',
        'riseup_group_id' => 'riseup_group_id',
        'moodle_course_id' => 'moodle_course_id',
        'thinkific_course_id' => 'thinkific_course_id',
        'lms_custom_url' => 'lms_custom_url',
        'visuel_url' => 'visuel_url',
        'document_presentation_url' => 'document_presentation_url',
        'public_url_catalogue' => 'public_url_catalogue',
        'doc_type_catalogue_url' => 'doc_type_catalogue_url',
        'competences_list' => 'competences_list',
        'certification_complete_code' => 'certification_complete_code',
        'blocs_competences_modifiables' => 'blocs_competences_modifiables',
        'moyenne_satisfaction' => 'moyenne_satisfaction',
        'satisfaction_nb_avis' => 'satisfaction_nb_avis',
        'satisfaction_nb_total' => 'satisfaction_nb_total',
        'taux_reponse' => 'taux_reponse',
        'taux_reussite' => 'taux_reussite',
        'modules_inclus' => 'modules_inclus',
        'eligible_cpf' => 'eligible_cpf',
        'prix_edof' => 'prix_edof',
        'frais_certif_inclus' => 'frais_certif_inclus',
        'frais_anpec' => 'frais_anpec',
        'detail_frais_anpec' => 'detail_frais_anpec',
        'langue' => 'langue',
        'objectif_general_id' => 'objectif_general_id',
        'niveau_entree_id' => 'niveau_entree_id',
        'type_parcours_id' => 'type_parcours_id',
        'codes_modalites_admission' => 'codes_modalites_admission',
        'created_at' => 'created_at',
        'id_add' => 'id_add',
        'updated_at' => 'updated_at',
        'id_edit' => 'id_edit',
        'deleted_at' => 'deleted_at',
        'id_delete' => 'id_delete',
        'centres' => 'centres',
        'concerned_by_passeport_prevention' => 'concerned_by_passeport_prevention',
        'type_document_delivre' => 'type_document_delivre',
        'type_jdr' => 'type_jdr',
        'nom_jdr' => 'nom_jdr',
        'mode_obtention_jdr' => 'mode_obtention_jdr',
        'competences_rome' => 'competences_rome'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'id_externe' => 'setIdExterne',
        'intitule' => 'setIntitule',
        'intitule_court' => 'setIntituleCourt',
        'slug' => 'setSlug',
        'color' => 'setColor',
        'color_adf_par_defaut' => 'setColorAdfParDefaut',
        'numero' => 'setNumero',
        'numero_complet' => 'setNumeroComplet',
        'numero_perso' => 'setNumeroPerso',
        'numero_comptable' => 'setNumeroComptable',
        'code_analytique' => 'setCodeAnalytique',
        'id_categorie_produit' => 'setIdCategorieProduit',
        'id_categorie_module' => 'setIdCategorieModule',
        'mode_organisation' => 'setModeOrganisation',
        'catalogue' => 'setCatalogue',
        'catalogue_order' => 'setCatalogueOrder',
        'catalogue_limited_visibility' => 'setCatalogueLimitedVisibility',
        'nouveaute' => 'setNouveaute',
        'mention_a_partir_de' => 'setMentionAPartirDe',
        'include_in_bpf' => 'setIncludeInBpf',
        'global_visible' => 'setGlobalVisible',
        'auto_validate_inscriptions' => 'setAutoValidateInscriptions',
        'objectif_par_defaut' => 'setObjectifParDefaut',
        'id_responsable' => 'setIdResponsable',
        'duree_heures' => 'setDureeHeures',
        'duree_jours' => 'setDureeJours',
        'duree_de_validite' => 'setDureeDeValidite',
        'duree_planning_type' => 'setDureePlanningType',
        'duree_plage_jours' => 'setDureePlageJours',
        'remplissage_progressif' => 'setRemplissageProgressif',
        'planning_type' => 'setPlanningType',
        'hors_formation_dates' => 'setHorsFormationDates',
        'hors_formation_prix_par_jour' => 'setHorsFormationPrixParJour',
        'nb_participants_min' => 'setNbParticipantsMin',
        'nb_participants' => 'setNbParticipants',
        'prix' => 'setPrix',
        'prix_intra' => 'setPrixIntra',
        'prix_inter_category_1' => 'setPrixInterCategory1',
        'prix_intra_category_1' => 'setPrixIntraCategory1',
        'prix_achat' => 'setPrixAchat',
        'id_formateur' => 'setIdFormateur',
        'id_entreprise_formateur' => 'setIdEntrepriseFormateur',
        'id_salle_de_formation' => 'setIdSalleDeFormation',
        'code_cpf_id' => 'setCodeCpfId',
        'code_certification_id' => 'setCodeCertificationId',
        'code_certifinfo' => 'setCodeCertifinfo',
        'is_master_module' => 'setIsMasterModule',
        'id_formacode' => 'setIdFormacode',
        'id_specialite' => 'setIdSpecialite',
        'satisfaction_evaluable' => 'setSatisfactionEvaluable',
        'evaluation_evaluable' => 'setEvaluationEvaluable',
        'cache_note_moyenne' => 'setCacheNoteMoyenne',
        'cache_taux_reussite' => 'setCacheTauxReussite',
        'moyenne_satisfaction_init' => 'setMoyenneSatisfactionInit',
        'ponderation_satisfaction_init' => 'setPonderationSatisfactionInit',
        'date_satisfaction_init' => 'setDateSatisfactionInit',
        'taux_reussite_evaluation_init' => 'setTauxReussiteEvaluationInit',
        'ponderation_evaluation_init' => 'setPonderationEvaluationInit',
        'date_evaluation_init' => 'setDateEvaluationInit',
        'description' => 'setDescription',
        'description_meta' => 'setDescriptionMeta',
        'objectif' => 'setObjectif',
        'public_vise' => 'setPublicVise',
        'pre_requis' => 'setPreRequis',
        'profil_formateurs' => 'setProfilFormateurs',
        'modalites_pedagogiques' => 'setModalitesPedagogiques',
        'type_reconnaissance' => 'setTypeReconnaissance',
        'indicateurs_resultat' => 'setIndicateursResultat',
        'moyens_supports_pedagogiques' => 'setMoyensSupportsPedagogiques',
        'modalites_devaluation' => 'setModalitesDevaluation',
        'infos_admission' => 'setInfosAdmission',
        'accessibilite' => 'setAccessibilite',
        'points_forts' => 'setPointsForts',
        'commentaires_devis' => 'setCommentairesDevis',
        'infos_adf' => 'setInfosAdf',
        'stripe_catalogue_public_payment_strategy_particulier' => 'setStripeCataloguePublicPaymentStrategyParticulier',
        'stripe_catalogue_public_module_help_text_particulier' => 'setStripeCataloguePublicModuleHelpTextParticulier',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'setStripeCataloguePublicPaymentStrategyEntreprise',
        'stripe_catalogue_public_module_help_text_entreprise' => 'setStripeCataloguePublicModuleHelpTextEntreprise',
        'paiement_acompte_cp' => 'setPaiementAcompteCp',
        'dokeos_training_id' => 'setDokeosTrainingId',
        'lmsuniversel_training_id' => 'setLmsuniverselTrainingId',
        'tslearning_path_id' => 'setTslearningPathId',
        'tslearning_group_id' => 'setTslearningGroupId',
        'riseup_course_id' => 'setRiseupCourseId',
        'riseup_group_id' => 'setRiseupGroupId',
        'moodle_course_id' => 'setMoodleCourseId',
        'thinkific_course_id' => 'setThinkificCourseId',
        'lms_custom_url' => 'setLmsCustomUrl',
        'visuel_url' => 'setVisuelUrl',
        'document_presentation_url' => 'setDocumentPresentationUrl',
        'public_url_catalogue' => 'setPublicUrlCatalogue',
        'doc_type_catalogue_url' => 'setDocTypeCatalogueUrl',
        'competences_list' => 'setCompetencesList',
        'certification_complete_code' => 'setCertificationCompleteCode',
        'blocs_competences_modifiables' => 'setBlocsCompetencesModifiables',
        'moyenne_satisfaction' => 'setMoyenneSatisfaction',
        'satisfaction_nb_avis' => 'setSatisfactionNbAvis',
        'satisfaction_nb_total' => 'setSatisfactionNbTotal',
        'taux_reponse' => 'setTauxReponse',
        'taux_reussite' => 'setTauxReussite',
        'modules_inclus' => 'setModulesInclus',
        'eligible_cpf' => 'setEligibleCpf',
        'prix_edof' => 'setPrixEdof',
        'frais_certif_inclus' => 'setFraisCertifInclus',
        'frais_anpec' => 'setFraisAnpec',
        'detail_frais_anpec' => 'setDetailFraisAnpec',
        'langue' => 'setLangue',
        'objectif_general_id' => 'setObjectifGeneralId',
        'niveau_entree_id' => 'setNiveauEntreeId',
        'type_parcours_id' => 'setTypeParcoursId',
        'codes_modalites_admission' => 'setCodesModalitesAdmission',
        'created_at' => 'setCreatedAt',
        'id_add' => 'setIdAdd',
        'updated_at' => 'setUpdatedAt',
        'id_edit' => 'setIdEdit',
        'deleted_at' => 'setDeletedAt',
        'id_delete' => 'setIdDelete',
        'centres' => 'setCentres',
        'concerned_by_passeport_prevention' => 'setConcernedByPasseportPrevention',
        'type_document_delivre' => 'setTypeDocumentDelivre',
        'type_jdr' => 'setTypeJdr',
        'nom_jdr' => 'setNomJdr',
        'mode_obtention_jdr' => 'setModeObtentionJdr',
        'competences_rome' => 'setCompetencesRome'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'id_externe' => 'getIdExterne',
        'intitule' => 'getIntitule',
        'intitule_court' => 'getIntituleCourt',
        'slug' => 'getSlug',
        'color' => 'getColor',
        'color_adf_par_defaut' => 'getColorAdfParDefaut',
        'numero' => 'getNumero',
        'numero_complet' => 'getNumeroComplet',
        'numero_perso' => 'getNumeroPerso',
        'numero_comptable' => 'getNumeroComptable',
        'code_analytique' => 'getCodeAnalytique',
        'id_categorie_produit' => 'getIdCategorieProduit',
        'id_categorie_module' => 'getIdCategorieModule',
        'mode_organisation' => 'getModeOrganisation',
        'catalogue' => 'getCatalogue',
        'catalogue_order' => 'getCatalogueOrder',
        'catalogue_limited_visibility' => 'getCatalogueLimitedVisibility',
        'nouveaute' => 'getNouveaute',
        'mention_a_partir_de' => 'getMentionAPartirDe',
        'include_in_bpf' => 'getIncludeInBpf',
        'global_visible' => 'getGlobalVisible',
        'auto_validate_inscriptions' => 'getAutoValidateInscriptions',
        'objectif_par_defaut' => 'getObjectifParDefaut',
        'id_responsable' => 'getIdResponsable',
        'duree_heures' => 'getDureeHeures',
        'duree_jours' => 'getDureeJours',
        'duree_de_validite' => 'getDureeDeValidite',
        'duree_planning_type' => 'getDureePlanningType',
        'duree_plage_jours' => 'getDureePlageJours',
        'remplissage_progressif' => 'getRemplissageProgressif',
        'planning_type' => 'getPlanningType',
        'hors_formation_dates' => 'getHorsFormationDates',
        'hors_formation_prix_par_jour' => 'getHorsFormationPrixParJour',
        'nb_participants_min' => 'getNbParticipantsMin',
        'nb_participants' => 'getNbParticipants',
        'prix' => 'getPrix',
        'prix_intra' => 'getPrixIntra',
        'prix_inter_category_1' => 'getPrixInterCategory1',
        'prix_intra_category_1' => 'getPrixIntraCategory1',
        'prix_achat' => 'getPrixAchat',
        'id_formateur' => 'getIdFormateur',
        'id_entreprise_formateur' => 'getIdEntrepriseFormateur',
        'id_salle_de_formation' => 'getIdSalleDeFormation',
        'code_cpf_id' => 'getCodeCpfId',
        'code_certification_id' => 'getCodeCertificationId',
        'code_certifinfo' => 'getCodeCertifinfo',
        'is_master_module' => 'getIsMasterModule',
        'id_formacode' => 'getIdFormacode',
        'id_specialite' => 'getIdSpecialite',
        'satisfaction_evaluable' => 'getSatisfactionEvaluable',
        'evaluation_evaluable' => 'getEvaluationEvaluable',
        'cache_note_moyenne' => 'getCacheNoteMoyenne',
        'cache_taux_reussite' => 'getCacheTauxReussite',
        'moyenne_satisfaction_init' => 'getMoyenneSatisfactionInit',
        'ponderation_satisfaction_init' => 'getPonderationSatisfactionInit',
        'date_satisfaction_init' => 'getDateSatisfactionInit',
        'taux_reussite_evaluation_init' => 'getTauxReussiteEvaluationInit',
        'ponderation_evaluation_init' => 'getPonderationEvaluationInit',
        'date_evaluation_init' => 'getDateEvaluationInit',
        'description' => 'getDescription',
        'description_meta' => 'getDescriptionMeta',
        'objectif' => 'getObjectif',
        'public_vise' => 'getPublicVise',
        'pre_requis' => 'getPreRequis',
        'profil_formateurs' => 'getProfilFormateurs',
        'modalites_pedagogiques' => 'getModalitesPedagogiques',
        'type_reconnaissance' => 'getTypeReconnaissance',
        'indicateurs_resultat' => 'getIndicateursResultat',
        'moyens_supports_pedagogiques' => 'getMoyensSupportsPedagogiques',
        'modalites_devaluation' => 'getModalitesDevaluation',
        'infos_admission' => 'getInfosAdmission',
        'accessibilite' => 'getAccessibilite',
        'points_forts' => 'getPointsForts',
        'commentaires_devis' => 'getCommentairesDevis',
        'infos_adf' => 'getInfosAdf',
        'stripe_catalogue_public_payment_strategy_particulier' => 'getStripeCataloguePublicPaymentStrategyParticulier',
        'stripe_catalogue_public_module_help_text_particulier' => 'getStripeCataloguePublicModuleHelpTextParticulier',
        'stripe_catalogue_public_payment_strategy_entreprise' => 'getStripeCataloguePublicPaymentStrategyEntreprise',
        'stripe_catalogue_public_module_help_text_entreprise' => 'getStripeCataloguePublicModuleHelpTextEntreprise',
        'paiement_acompte_cp' => 'getPaiementAcompteCp',
        'dokeos_training_id' => 'getDokeosTrainingId',
        'lmsuniversel_training_id' => 'getLmsuniverselTrainingId',
        'tslearning_path_id' => 'getTslearningPathId',
        'tslearning_group_id' => 'getTslearningGroupId',
        'riseup_course_id' => 'getRiseupCourseId',
        'riseup_group_id' => 'getRiseupGroupId',
        'moodle_course_id' => 'getMoodleCourseId',
        'thinkific_course_id' => 'getThinkificCourseId',
        'lms_custom_url' => 'getLmsCustomUrl',
        'visuel_url' => 'getVisuelUrl',
        'document_presentation_url' => 'getDocumentPresentationUrl',
        'public_url_catalogue' => 'getPublicUrlCatalogue',
        'doc_type_catalogue_url' => 'getDocTypeCatalogueUrl',
        'competences_list' => 'getCompetencesList',
        'certification_complete_code' => 'getCertificationCompleteCode',
        'blocs_competences_modifiables' => 'getBlocsCompetencesModifiables',
        'moyenne_satisfaction' => 'getMoyenneSatisfaction',
        'satisfaction_nb_avis' => 'getSatisfactionNbAvis',
        'satisfaction_nb_total' => 'getSatisfactionNbTotal',
        'taux_reponse' => 'getTauxReponse',
        'taux_reussite' => 'getTauxReussite',
        'modules_inclus' => 'getModulesInclus',
        'eligible_cpf' => 'getEligibleCpf',
        'prix_edof' => 'getPrixEdof',
        'frais_certif_inclus' => 'getFraisCertifInclus',
        'frais_anpec' => 'getFraisAnpec',
        'detail_frais_anpec' => 'getDetailFraisAnpec',
        'langue' => 'getLangue',
        'objectif_general_id' => 'getObjectifGeneralId',
        'niveau_entree_id' => 'getNiveauEntreeId',
        'type_parcours_id' => 'getTypeParcoursId',
        'codes_modalites_admission' => 'getCodesModalitesAdmission',
        'created_at' => 'getCreatedAt',
        'id_add' => 'getIdAdd',
        'updated_at' => 'getUpdatedAt',
        'id_edit' => 'getIdEdit',
        'deleted_at' => 'getDeletedAt',
        'id_delete' => 'getIdDelete',
        'centres' => 'getCentres',
        'concerned_by_passeport_prevention' => 'getConcernedByPasseportPrevention',
        'type_document_delivre' => 'getTypeDocumentDelivre',
        'type_jdr' => 'getTypeJdr',
        'nom_jdr' => 'getNomJdr',
        'mode_obtention_jdr' => 'getModeObtentionJdr',
        'competences_rome' => 'getCompetencesRome'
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
        $this->setIfExists('id_externe', $data ?? [], null);
        $this->setIfExists('intitule', $data ?? [], null);
        $this->setIfExists('intitule_court', $data ?? [], null);
        $this->setIfExists('slug', $data ?? [], null);
        $this->setIfExists('color', $data ?? [], null);
        $this->setIfExists('color_adf_par_defaut', $data ?? [], null);
        $this->setIfExists('numero', $data ?? [], null);
        $this->setIfExists('numero_complet', $data ?? [], null);
        $this->setIfExists('numero_perso', $data ?? [], null);
        $this->setIfExists('numero_comptable', $data ?? [], null);
        $this->setIfExists('code_analytique', $data ?? [], null);
        $this->setIfExists('id_categorie_produit', $data ?? [], null);
        $this->setIfExists('id_categorie_module', $data ?? [], null);
        $this->setIfExists('mode_organisation', $data ?? [], null);
        $this->setIfExists('catalogue', $data ?? [], null);
        $this->setIfExists('catalogue_order', $data ?? [], null);
        $this->setIfExists('catalogue_limited_visibility', $data ?? [], null);
        $this->setIfExists('nouveaute', $data ?? [], null);
        $this->setIfExists('mention_a_partir_de', $data ?? [], null);
        $this->setIfExists('include_in_bpf', $data ?? [], null);
        $this->setIfExists('global_visible', $data ?? [], null);
        $this->setIfExists('auto_validate_inscriptions', $data ?? [], null);
        $this->setIfExists('objectif_par_defaut', $data ?? [], null);
        $this->setIfExists('id_responsable', $data ?? [], null);
        $this->setIfExists('duree_heures', $data ?? [], null);
        $this->setIfExists('duree_jours', $data ?? [], null);
        $this->setIfExists('duree_de_validite', $data ?? [], null);
        $this->setIfExists('duree_planning_type', $data ?? [], null);
        $this->setIfExists('duree_plage_jours', $data ?? [], null);
        $this->setIfExists('remplissage_progressif', $data ?? [], null);
        $this->setIfExists('planning_type', $data ?? [], null);
        $this->setIfExists('hors_formation_dates', $data ?? [], null);
        $this->setIfExists('hors_formation_prix_par_jour', $data ?? [], null);
        $this->setIfExists('nb_participants_min', $data ?? [], null);
        $this->setIfExists('nb_participants', $data ?? [], null);
        $this->setIfExists('prix', $data ?? [], null);
        $this->setIfExists('prix_intra', $data ?? [], null);
        $this->setIfExists('prix_inter_category_1', $data ?? [], null);
        $this->setIfExists('prix_intra_category_1', $data ?? [], null);
        $this->setIfExists('prix_achat', $data ?? [], null);
        $this->setIfExists('id_formateur', $data ?? [], null);
        $this->setIfExists('id_entreprise_formateur', $data ?? [], null);
        $this->setIfExists('id_salle_de_formation', $data ?? [], null);
        $this->setIfExists('code_cpf_id', $data ?? [], null);
        $this->setIfExists('code_certification_id', $data ?? [], null);
        $this->setIfExists('code_certifinfo', $data ?? [], null);
        $this->setIfExists('is_master_module', $data ?? [], null);
        $this->setIfExists('id_formacode', $data ?? [], null);
        $this->setIfExists('id_specialite', $data ?? [], null);
        $this->setIfExists('satisfaction_evaluable', $data ?? [], null);
        $this->setIfExists('evaluation_evaluable', $data ?? [], null);
        $this->setIfExists('cache_note_moyenne', $data ?? [], null);
        $this->setIfExists('cache_taux_reussite', $data ?? [], null);
        $this->setIfExists('moyenne_satisfaction_init', $data ?? [], null);
        $this->setIfExists('ponderation_satisfaction_init', $data ?? [], null);
        $this->setIfExists('date_satisfaction_init', $data ?? [], null);
        $this->setIfExists('taux_reussite_evaluation_init', $data ?? [], null);
        $this->setIfExists('ponderation_evaluation_init', $data ?? [], null);
        $this->setIfExists('date_evaluation_init', $data ?? [], null);
        $this->setIfExists('description', $data ?? [], null);
        $this->setIfExists('description_meta', $data ?? [], null);
        $this->setIfExists('objectif', $data ?? [], null);
        $this->setIfExists('public_vise', $data ?? [], null);
        $this->setIfExists('pre_requis', $data ?? [], null);
        $this->setIfExists('profil_formateurs', $data ?? [], null);
        $this->setIfExists('modalites_pedagogiques', $data ?? [], null);
        $this->setIfExists('type_reconnaissance', $data ?? [], null);
        $this->setIfExists('indicateurs_resultat', $data ?? [], null);
        $this->setIfExists('moyens_supports_pedagogiques', $data ?? [], null);
        $this->setIfExists('modalites_devaluation', $data ?? [], null);
        $this->setIfExists('infos_admission', $data ?? [], null);
        $this->setIfExists('accessibilite', $data ?? [], null);
        $this->setIfExists('points_forts', $data ?? [], null);
        $this->setIfExists('commentaires_devis', $data ?? [], null);
        $this->setIfExists('infos_adf', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_payment_strategy_particulier', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_module_help_text_particulier', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_payment_strategy_entreprise', $data ?? [], null);
        $this->setIfExists('stripe_catalogue_public_module_help_text_entreprise', $data ?? [], null);
        $this->setIfExists('paiement_acompte_cp', $data ?? [], null);
        $this->setIfExists('dokeos_training_id', $data ?? [], null);
        $this->setIfExists('lmsuniversel_training_id', $data ?? [], null);
        $this->setIfExists('tslearning_path_id', $data ?? [], null);
        $this->setIfExists('tslearning_group_id', $data ?? [], null);
        $this->setIfExists('riseup_course_id', $data ?? [], null);
        $this->setIfExists('riseup_group_id', $data ?? [], null);
        $this->setIfExists('moodle_course_id', $data ?? [], null);
        $this->setIfExists('thinkific_course_id', $data ?? [], null);
        $this->setIfExists('lms_custom_url', $data ?? [], null);
        $this->setIfExists('visuel_url', $data ?? [], null);
        $this->setIfExists('document_presentation_url', $data ?? [], null);
        $this->setIfExists('public_url_catalogue', $data ?? [], null);
        $this->setIfExists('doc_type_catalogue_url', $data ?? [], null);
        $this->setIfExists('competences_list', $data ?? [], null);
        $this->setIfExists('certification_complete_code', $data ?? [], null);
        $this->setIfExists('blocs_competences_modifiables', $data ?? [], null);
        $this->setIfExists('moyenne_satisfaction', $data ?? [], null);
        $this->setIfExists('satisfaction_nb_avis', $data ?? [], null);
        $this->setIfExists('satisfaction_nb_total', $data ?? [], null);
        $this->setIfExists('taux_reponse', $data ?? [], null);
        $this->setIfExists('taux_reussite', $data ?? [], null);
        $this->setIfExists('modules_inclus', $data ?? [], null);
        $this->setIfExists('eligible_cpf', $data ?? [], null);
        $this->setIfExists('prix_edof', $data ?? [], null);
        $this->setIfExists('frais_certif_inclus', $data ?? [], null);
        $this->setIfExists('frais_anpec', $data ?? [], null);
        $this->setIfExists('detail_frais_anpec', $data ?? [], null);
        $this->setIfExists('langue', $data ?? [], null);
        $this->setIfExists('objectif_general_id', $data ?? [], null);
        $this->setIfExists('niveau_entree_id', $data ?? [], null);
        $this->setIfExists('type_parcours_id', $data ?? [], null);
        $this->setIfExists('codes_modalites_admission', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('id_add', $data ?? [], null);
        $this->setIfExists('updated_at', $data ?? [], null);
        $this->setIfExists('id_edit', $data ?? [], null);
        $this->setIfExists('deleted_at', $data ?? [], null);
        $this->setIfExists('id_delete', $data ?? [], null);
        $this->setIfExists('centres', $data ?? [], null);
        $this->setIfExists('concerned_by_passeport_prevention', $data ?? [], null);
        $this->setIfExists('type_document_delivre', $data ?? [], null);
        $this->setIfExists('type_jdr', $data ?? [], null);
        $this->setIfExists('nom_jdr', $data ?? [], null);
        $this->setIfExists('mode_obtention_jdr', $data ?? [], null);
        $this->setIfExists('competences_rome', $data ?? [], null);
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
    public function getId(): ?int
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
    public function setId(?int $id): static
    {
        if (is_null($id)) {
            array_push($this->openAPINullablesSetToNull, 'id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id'] = $id;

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
     * @param string|null $id_externe id_externe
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
     * @param string|null $intitule_court intitule_court
     *
     * @return $this
     */
    public function setIntituleCourt(?string $intitule_court): static
    {
        if (is_null($intitule_court)) {
            throw new InvalidArgumentException('non-nullable intitule_court cannot be null');
        }
        $this->container['intitule_court'] = $intitule_court;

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
     * @param string|null $slug slug
     *
     * @return $this
     */
    public function setSlug(?string $slug): static
    {
        if (is_null($slug)) {
            throw new InvalidArgumentException('non-nullable slug cannot be null');
        }
        $this->container['slug'] = $slug;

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
     * @param string|null $color color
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
     * @param string|null $color_adf_par_defaut color_adf_par_defaut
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
     * @param string|null $numero_comptable numero_comptable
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
     * Gets code_analytique
     *
     * @return string|null
     */
    public function getCodeAnalytique(): ?string
    {
        return $this->container['code_analytique'];
    }

    /**
     * Sets code_analytique
     *
     * @param string|null $code_analytique code_analytique
     *
     * @return $this
     */
    public function setCodeAnalytique(?string $code_analytique): static
    {
        if (is_null($code_analytique)) {
            array_push($this->openAPINullablesSetToNull, 'code_analytique');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('code_analytique', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['code_analytique'] = $code_analytique;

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
     * @param int|null $id_categorie_module id_categorie_module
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
     * @param string|null $mode_organisation mode_organisation
     *
     * @return $this
     */
    public function setModeOrganisation(?string $mode_organisation): static
    {
        if (is_null($mode_organisation)) {
            throw new InvalidArgumentException('non-nullable mode_organisation cannot be null');
        }
        $this->container['mode_organisation'] = $mode_organisation;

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
     * @param bool|null $catalogue catalogue
     *
     * @return $this
     */
    public function setCatalogue(?bool $catalogue): static
    {
        if (is_null($catalogue)) {
            throw new InvalidArgumentException('non-nullable catalogue cannot be null');
        }
        $this->container['catalogue'] = $catalogue;

        return $this;
    }

    /**
     * Gets catalogue_order
     *
     * @return string|null
     */
    public function getCatalogueOrder(): ?string
    {
        return $this->container['catalogue_order'];
    }

    /**
     * Sets catalogue_order
     *
     * @param string|null $catalogue_order catalogue_order
     *
     * @return $this
     */
    public function setCatalogueOrder(?string $catalogue_order): static
    {
        if (is_null($catalogue_order)) {
            array_push($this->openAPINullablesSetToNull, 'catalogue_order');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('catalogue_order', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['catalogue_order'] = $catalogue_order;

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
     * @param bool|null $catalogue_limited_visibility catalogue_limited_visibility
     *
     * @return $this
     */
    public function setCatalogueLimitedVisibility(?bool $catalogue_limited_visibility): static
    {
        if (is_null($catalogue_limited_visibility)) {
            throw new InvalidArgumentException('non-nullable catalogue_limited_visibility cannot be null');
        }
        $this->container['catalogue_limited_visibility'] = $catalogue_limited_visibility;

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
     * @param bool|null $nouveaute nouveaute
     *
     * @return $this
     */
    public function setNouveaute(?bool $nouveaute): static
    {
        if (is_null($nouveaute)) {
            throw new InvalidArgumentException('non-nullable nouveaute cannot be null');
        }
        $this->container['nouveaute'] = $nouveaute;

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
     * @param bool|null $mention_a_partir_de mention_a_partir_de
     *
     * @return $this
     */
    public function setMentionAPartirDe(?bool $mention_a_partir_de): static
    {
        if (is_null($mention_a_partir_de)) {
            throw new InvalidArgumentException('non-nullable mention_a_partir_de cannot be null');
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
     * @param bool|null $include_in_bpf include_in_bpf
     *
     * @return $this
     */
    public function setIncludeInBpf(?bool $include_in_bpf): static
    {
        if (is_null($include_in_bpf)) {
            throw new InvalidArgumentException('non-nullable include_in_bpf cannot be null');
        }
        $this->container['include_in_bpf'] = $include_in_bpf;

        return $this;
    }

    /**
     * Gets global_visible
     *
     * @return bool|null
     */
    public function getGlobalVisible(): ?bool
    {
        return $this->container['global_visible'];
    }

    /**
     * Sets global_visible
     *
     * @param bool|null $global_visible `true` : module visible sur tous les centres de formation. `false` : visible seulement sur les centres renvoyés par `include=centres`, ceux que l'on envoie en `id_centre_de_formation`.
     *
     * @return $this
     */
    public function setGlobalVisible(?bool $global_visible): static
    {
        if (is_null($global_visible)) {
            throw new InvalidArgumentException('non-nullable global_visible cannot be null');
        }
        $this->container['global_visible'] = $global_visible;

        return $this;
    }

    /**
     * Gets auto_validate_inscriptions
     *
     * @return string|null
     */
    public function getAutoValidateInscriptions(): ?string
    {
        return $this->container['auto_validate_inscriptions'];
    }

    /**
     * Sets auto_validate_inscriptions
     *
     * @param string|null $auto_validate_inscriptions auto_validate_inscriptions
     *
     * @return $this
     */
    public function setAutoValidateInscriptions(?string $auto_validate_inscriptions): static
    {
        if (is_null($auto_validate_inscriptions)) {
            array_push($this->openAPINullablesSetToNull, 'auto_validate_inscriptions');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('auto_validate_inscriptions', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['auto_validate_inscriptions'] = $auto_validate_inscriptions;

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
     * @param string|null $objectif_par_defaut objectif_par_defaut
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
        $this->container['objectif_par_defaut'] = $objectif_par_defaut;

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
     * @param int|null $id_responsable id_responsable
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
     * Gets duree_heures
     *
     * @return int|null
     */
    public function getDureeHeures(): ?int
    {
        return $this->container['duree_heures'];
    }

    /**
     * Sets duree_heures
     *
     * @param int|null $duree_heures duree_heures
     *
     * @return $this
     */
    public function setDureeHeures(?int $duree_heures): static
    {
        if (is_null($duree_heures)) {
            throw new InvalidArgumentException('non-nullable duree_heures cannot be null');
        }
        $this->container['duree_heures'] = $duree_heures;

        return $this;
    }

    /**
     * Gets duree_jours
     *
     * @return int|null
     */
    public function getDureeJours(): ?int
    {
        return $this->container['duree_jours'];
    }

    /**
     * Sets duree_jours
     *
     * @param int|null $duree_jours duree_jours
     *
     * @return $this
     */
    public function setDureeJours(?int $duree_jours): static
    {
        if (is_null($duree_jours)) {
            throw new InvalidArgumentException('non-nullable duree_jours cannot be null');
        }
        $this->container['duree_jours'] = $duree_jours;

        return $this;
    }

    /**
     * Gets duree_de_validite
     *
     * @return string|null
     */
    public function getDureeDeValidite(): ?string
    {
        return $this->container['duree_de_validite'];
    }

    /**
     * Sets duree_de_validite
     *
     * @param string|null $duree_de_validite duree_de_validite
     *
     * @return $this
     */
    public function setDureeDeValidite(?string $duree_de_validite): static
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
     * Gets duree_planning_type
     *
     * @return string|null
     */
    public function getDureePlanningType(): ?string
    {
        return $this->container['duree_planning_type'];
    }

    /**
     * Sets duree_planning_type
     *
     * @param string|null $duree_planning_type duree_planning_type
     *
     * @return $this
     */
    public function setDureePlanningType(?string $duree_planning_type): static
    {
        if (is_null($duree_planning_type)) {
            array_push($this->openAPINullablesSetToNull, 'duree_planning_type');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('duree_planning_type', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['duree_planning_type'] = $duree_planning_type;

        return $this;
    }

    /**
     * Gets duree_plage_jours
     *
     * @return string|null
     */
    public function getDureePlageJours(): ?string
    {
        return $this->container['duree_plage_jours'];
    }

    /**
     * Sets duree_plage_jours
     *
     * @param string|null $duree_plage_jours duree_plage_jours
     *
     * @return $this
     */
    public function setDureePlageJours(?string $duree_plage_jours): static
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
     * Gets remplissage_progressif
     *
     * @return bool|null
     */
    public function getRemplissageProgressif(): ?bool
    {
        return $this->container['remplissage_progressif'];
    }

    /**
     * Sets remplissage_progressif
     *
     * @param bool|null $remplissage_progressif `true` quand la durée de la formation diffère de celle de son planning type, ou quand ni l'une ni l'autre n'est renseignée (planification progressive) : les sessions programmées depuis le module se planifient au fur et à mesure. Toujours `false` sur un produit hors formation et en e-learning asynchrone.
     *
     * @return $this
     */
    public function setRemplissageProgressif(?bool $remplissage_progressif): static
    {
        if (is_null($remplissage_progressif)) {
            throw new InvalidArgumentException('non-nullable remplissage_progressif cannot be null');
        }
        $this->container['remplissage_progressif'] = $remplissage_progressif;

        return $this;
    }

    /**
     * Gets planning_type
     *
     * @return \Dbout\DendreoSdk\Model\ModulePlanningTypeInner[]|null
     */
    public function getPlanningType(): ?array
    {
        return $this->container['planning_type'];
    }

    /**
     * Sets planning_type
     *
     * @param \Dbout\DendreoSdk\Model\ModulePlanningTypeInner[]|null $planning_type planning_type
     *
     * @return $this
     */
    public function setPlanningType(?array $planning_type): static
    {
        if (is_null($planning_type)) {
            throw new InvalidArgumentException('non-nullable planning_type cannot be null');
        }
        $this->container['planning_type'] = $planning_type;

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
     * @param bool|null $hors_formation_dates hors_formation_dates
     *
     * @return $this
     */
    public function setHorsFormationDates(?bool $hors_formation_dates): static
    {
        if (is_null($hors_formation_dates)) {
            throw new InvalidArgumentException('non-nullable hors_formation_dates cannot be null');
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
     * @param bool|null $hors_formation_prix_par_jour hors_formation_prix_par_jour
     *
     * @return $this
     */
    public function setHorsFormationPrixParJour(?bool $hors_formation_prix_par_jour): static
    {
        if (is_null($hors_formation_prix_par_jour)) {
            throw new InvalidArgumentException('non-nullable hors_formation_prix_par_jour cannot be null');
        }
        $this->container['hors_formation_prix_par_jour'] = $hors_formation_prix_par_jour;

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
     * @param int|null $nb_participants_min nb_participants_min
     *
     * @return $this
     */
    public function setNbParticipantsMin(?int $nb_participants_min): static
    {
        if (is_null($nb_participants_min)) {
            throw new InvalidArgumentException('non-nullable nb_participants_min cannot be null');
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
     * @param int|null $nb_participants nb_participants
     *
     * @return $this
     */
    public function setNbParticipants(?int $nb_participants): static
    {
        if (is_null($nb_participants)) {
            throw new InvalidArgumentException('non-nullable nb_participants cannot be null');
        }
        $this->container['nb_participants'] = $nb_participants;

        return $this;
    }

    /**
     * Gets prix
     *
     * @return int|null
     */
    public function getPrix(): ?int
    {
        return $this->container['prix'];
    }

    /**
     * Sets prix
     *
     * @param int|null $prix prix
     *
     * @return $this
     */
    public function setPrix(?int $prix): static
    {
        if (is_null($prix)) {
            throw new InvalidArgumentException('non-nullable prix cannot be null');
        }
        $this->container['prix'] = $prix;

        return $this;
    }

    /**
     * Gets prix_intra
     *
     * @return int|null
     */
    public function getPrixIntra(): ?int
    {
        return $this->container['prix_intra'];
    }

    /**
     * Sets prix_intra
     *
     * @param int|null $prix_intra prix_intra
     *
     * @return $this
     */
    public function setPrixIntra(?int $prix_intra): static
    {
        if (is_null($prix_intra)) {
            throw new InvalidArgumentException('non-nullable prix_intra cannot be null');
        }
        $this->container['prix_intra'] = $prix_intra;

        return $this;
    }

    /**
     * Gets prix_inter_category_1
     *
     * @return string|null
     */
    public function getPrixInterCategory1(): ?string
    {
        return $this->container['prix_inter_category_1'];
    }

    /**
     * Sets prix_inter_category_1
     *
     * @param string|null $prix_inter_category_1 prix_inter_category_1
     *
     * @return $this
     */
    public function setPrixInterCategory1(?string $prix_inter_category_1): static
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
     * @return string|null
     */
    public function getPrixIntraCategory1(): ?string
    {
        return $this->container['prix_intra_category_1'];
    }

    /**
     * Sets prix_intra_category_1
     *
     * @param string|null $prix_intra_category_1 prix_intra_category_1
     *
     * @return $this
     */
    public function setPrixIntraCategory1(?string $prix_intra_category_1): static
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
     * @return int|null
     */
    public function getPrixAchat(): ?int
    {
        return $this->container['prix_achat'];
    }

    /**
     * Sets prix_achat
     *
     * @param int|null $prix_achat prix_achat
     *
     * @return $this
     */
    public function setPrixAchat(?int $prix_achat): static
    {
        if (is_null($prix_achat)) {
            throw new InvalidArgumentException('non-nullable prix_achat cannot be null');
        }
        $this->container['prix_achat'] = $prix_achat;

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
     * @param int|null $id_formateur id_formateur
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
     * @param int|null $id_entreprise_formateur id_entreprise_formateur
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
     * @param int|null $id_salle_de_formation id_salle_de_formation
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
     * Gets code_cpf_id
     *
     * @return int|null
     */
    public function getCodeCpfId(): ?int
    {
        return $this->container['code_cpf_id'];
    }

    /**
     * Sets code_cpf_id
     *
     * @param int|null $code_cpf_id code_cpf_id
     *
     * @return $this
     */
    public function setCodeCpfId(?int $code_cpf_id): static
    {
        if (is_null($code_cpf_id)) {
            array_push($this->openAPINullablesSetToNull, 'code_cpf_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('code_cpf_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['code_cpf_id'] = $code_cpf_id;

        return $this;
    }

    /**
     * Gets code_certification_id
     *
     * @return int|null
     */
    public function getCodeCertificationId(): ?int
    {
        return $this->container['code_certification_id'];
    }

    /**
     * Sets code_certification_id
     *
     * @param int|null $code_certification_id code_certification_id
     *
     * @return $this
     */
    public function setCodeCertificationId(?int $code_certification_id): static
    {
        if (is_null($code_certification_id)) {
            array_push($this->openAPINullablesSetToNull, 'code_certification_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('code_certification_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['code_certification_id'] = $code_certification_id;

        return $this;
    }

    /**
     * Gets code_certifinfo
     *
     * @return string|null
     */
    public function getCodeCertifinfo(): ?string
    {
        return $this->container['code_certifinfo'];
    }

    /**
     * Sets code_certifinfo
     *
     * @param string|null $code_certifinfo code_certifinfo
     *
     * @return $this
     */
    public function setCodeCertifinfo(?string $code_certifinfo): static
    {
        if (is_null($code_certifinfo)) {
            array_push($this->openAPINullablesSetToNull, 'code_certifinfo');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('code_certifinfo', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['code_certifinfo'] = $code_certifinfo;

        return $this;
    }

    /**
     * Gets is_master_module
     *
     * @return bool|null
     */
    public function getIsMasterModule(): ?bool
    {
        return $this->container['is_master_module'];
    }

    /**
     * Sets is_master_module
     *
     * @param bool|null $is_master_module is_master_module
     *
     * @return $this
     */
    public function setIsMasterModule(?bool $is_master_module): static
    {
        if (is_null($is_master_module)) {
            throw new InvalidArgumentException('non-nullable is_master_module cannot be null');
        }
        $this->container['is_master_module'] = $is_master_module;

        return $this;
    }

    /**
     * Gets id_formacode
     *
     * @return int|null
     */
    public function getIdFormacode(): ?int
    {
        return $this->container['id_formacode'];
    }

    /**
     * Sets id_formacode
     *
     * @param int|null $id_formacode id_formacode
     *
     * @return $this
     */
    public function setIdFormacode(?int $id_formacode): static
    {
        if (is_null($id_formacode)) {
            array_push($this->openAPINullablesSetToNull, 'id_formacode');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('id_formacode', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['id_formacode'] = $id_formacode;

        return $this;
    }

    /**
     * Gets id_specialite
     *
     * @return int|null
     */
    public function getIdSpecialite(): ?int
    {
        return $this->container['id_specialite'];
    }

    /**
     * Sets id_specialite
     *
     * @param int|null $id_specialite id_specialite
     *
     * @return $this
     */
    public function setIdSpecialite(?int $id_specialite): static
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
     * @param bool|null $satisfaction_evaluable satisfaction_evaluable
     *
     * @return $this
     */
    public function setSatisfactionEvaluable(?bool $satisfaction_evaluable): static
    {
        if (is_null($satisfaction_evaluable)) {
            throw new InvalidArgumentException('non-nullable satisfaction_evaluable cannot be null');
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
     * @param bool|null $evaluation_evaluable evaluation_evaluable
     *
     * @return $this
     */
    public function setEvaluationEvaluable(?bool $evaluation_evaluable): static
    {
        if (is_null($evaluation_evaluable)) {
            throw new InvalidArgumentException('non-nullable evaluation_evaluable cannot be null');
        }
        $this->container['evaluation_evaluable'] = $evaluation_evaluable;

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
     * @param bool|null $cache_note_moyenne cache_note_moyenne
     *
     * @return $this
     */
    public function setCacheNoteMoyenne(?bool $cache_note_moyenne): static
    {
        if (is_null($cache_note_moyenne)) {
            throw new InvalidArgumentException('non-nullable cache_note_moyenne cannot be null');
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
     * @param bool|null $cache_taux_reussite cache_taux_reussite
     *
     * @return $this
     */
    public function setCacheTauxReussite(?bool $cache_taux_reussite): static
    {
        if (is_null($cache_taux_reussite)) {
            throw new InvalidArgumentException('non-nullable cache_taux_reussite cannot be null');
        }
        $this->container['cache_taux_reussite'] = $cache_taux_reussite;

        return $this;
    }

    /**
     * Gets moyenne_satisfaction_init
     *
     * @return string|null
     */
    public function getMoyenneSatisfactionInit(): ?string
    {
        return $this->container['moyenne_satisfaction_init'];
    }

    /**
     * Sets moyenne_satisfaction_init
     *
     * @param string|null $moyenne_satisfaction_init moyenne_satisfaction_init
     *
     * @return $this
     */
    public function setMoyenneSatisfactionInit(?string $moyenne_satisfaction_init): static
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
     * @return string|null
     */
    public function getPonderationSatisfactionInit(): ?string
    {
        return $this->container['ponderation_satisfaction_init'];
    }

    /**
     * Sets ponderation_satisfaction_init
     *
     * @param string|null $ponderation_satisfaction_init ponderation_satisfaction_init
     *
     * @return $this
     */
    public function setPonderationSatisfactionInit(?string $ponderation_satisfaction_init): static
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
     * @param string|null $date_satisfaction_init date_satisfaction_init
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
     * @return string|null
     */
    public function getTauxReussiteEvaluationInit(): ?string
    {
        return $this->container['taux_reussite_evaluation_init'];
    }

    /**
     * Sets taux_reussite_evaluation_init
     *
     * @param string|null $taux_reussite_evaluation_init taux_reussite_evaluation_init
     *
     * @return $this
     */
    public function setTauxReussiteEvaluationInit(?string $taux_reussite_evaluation_init): static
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
     * @return string|null
     */
    public function getPonderationEvaluationInit(): ?string
    {
        return $this->container['ponderation_evaluation_init'];
    }

    /**
     * Sets ponderation_evaluation_init
     *
     * @param string|null $ponderation_evaluation_init ponderation_evaluation_init
     *
     * @return $this
     */
    public function setPonderationEvaluationInit(?string $ponderation_evaluation_init): static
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
     * @param string|null $date_evaluation_init date_evaluation_init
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
     * @param string|null $description description
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        if (is_null($description)) {
            throw new InvalidArgumentException('non-nullable description cannot be null');
        }
        $this->container['description'] = $description;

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
     * @param string|null $description_meta description_meta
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
     * @param string|null $objectif objectif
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
     * @param string|null $public_vise public_vise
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
     * @param string|null $pre_requis pre_requis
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
     * @param string|null $profil_formateurs profil_formateurs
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
     * @param string|null $modalites_pedagogiques modalites_pedagogiques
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
     * @param string|null $type_reconnaissance type_reconnaissance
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
     * @param string|null $indicateurs_resultat indicateurs_resultat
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
     * @param string|null $moyens_supports_pedagogiques moyens_supports_pedagogiques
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
     * @param string|null $modalites_devaluation modalites_devaluation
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
     * @param string|null $infos_admission infos_admission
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
     * @param string|null $accessibilite accessibilite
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
     * @param string|null $points_forts points_forts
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
     * @param string|null $commentaires_devis commentaires_devis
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
     * @param string|null $infos_adf infos_adf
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
     * @param string|null $stripe_catalogue_public_payment_strategy_particulier stripe_catalogue_public_payment_strategy_particulier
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
        $this->container['stripe_catalogue_public_payment_strategy_particulier'] = $stripe_catalogue_public_payment_strategy_particulier;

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
     * @param string|null $stripe_catalogue_public_module_help_text_particulier stripe_catalogue_public_module_help_text_particulier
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
     * @param string|null $stripe_catalogue_public_payment_strategy_entreprise stripe_catalogue_public_payment_strategy_entreprise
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
        $this->container['stripe_catalogue_public_payment_strategy_entreprise'] = $stripe_catalogue_public_payment_strategy_entreprise;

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
     * @param string|null $stripe_catalogue_public_module_help_text_entreprise stripe_catalogue_public_module_help_text_entreprise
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
     * Gets paiement_acompte_cp
     *
     * @return string|null
     */
    public function getPaiementAcompteCp(): ?string
    {
        return $this->container['paiement_acompte_cp'];
    }

    /**
     * Sets paiement_acompte_cp
     *
     * @param string|null $paiement_acompte_cp paiement_acompte_cp
     *
     * @return $this
     */
    public function setPaiementAcompteCp(?string $paiement_acompte_cp): static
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
     * Gets dokeos_training_id
     *
     * @return int|null
     */
    public function getDokeosTrainingId(): ?int
    {
        return $this->container['dokeos_training_id'];
    }

    /**
     * Sets dokeos_training_id
     *
     * @param int|null $dokeos_training_id dokeos_training_id
     *
     * @return $this
     */
    public function setDokeosTrainingId(?int $dokeos_training_id): static
    {
        if (is_null($dokeos_training_id)) {
            array_push($this->openAPINullablesSetToNull, 'dokeos_training_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('dokeos_training_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['dokeos_training_id'] = $dokeos_training_id;

        return $this;
    }

    /**
     * Gets lmsuniversel_training_id
     *
     * @return int|null
     */
    public function getLmsuniverselTrainingId(): ?int
    {
        return $this->container['lmsuniversel_training_id'];
    }

    /**
     * Sets lmsuniversel_training_id
     *
     * @param int|null $lmsuniversel_training_id lmsuniversel_training_id
     *
     * @return $this
     */
    public function setLmsuniverselTrainingId(?int $lmsuniversel_training_id): static
    {
        if (is_null($lmsuniversel_training_id)) {
            array_push($this->openAPINullablesSetToNull, 'lmsuniversel_training_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('lmsuniversel_training_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['lmsuniversel_training_id'] = $lmsuniversel_training_id;

        return $this;
    }

    /**
     * Gets tslearning_path_id
     *
     * @return int|null
     */
    public function getTslearningPathId(): ?int
    {
        return $this->container['tslearning_path_id'];
    }

    /**
     * Sets tslearning_path_id
     *
     * @param int|null $tslearning_path_id tslearning_path_id
     *
     * @return $this
     */
    public function setTslearningPathId(?int $tslearning_path_id): static
    {
        if (is_null($tslearning_path_id)) {
            array_push($this->openAPINullablesSetToNull, 'tslearning_path_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('tslearning_path_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['tslearning_path_id'] = $tslearning_path_id;

        return $this;
    }

    /**
     * Gets tslearning_group_id
     *
     * @return int|null
     */
    public function getTslearningGroupId(): ?int
    {
        return $this->container['tslearning_group_id'];
    }

    /**
     * Sets tslearning_group_id
     *
     * @param int|null $tslearning_group_id tslearning_group_id
     *
     * @return $this
     */
    public function setTslearningGroupId(?int $tslearning_group_id): static
    {
        if (is_null($tslearning_group_id)) {
            array_push($this->openAPINullablesSetToNull, 'tslearning_group_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('tslearning_group_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['tslearning_group_id'] = $tslearning_group_id;

        return $this;
    }

    /**
     * Gets riseup_course_id
     *
     * @return int|null
     */
    public function getRiseupCourseId(): ?int
    {
        return $this->container['riseup_course_id'];
    }

    /**
     * Sets riseup_course_id
     *
     * @param int|null $riseup_course_id riseup_course_id
     *
     * @return $this
     */
    public function setRiseupCourseId(?int $riseup_course_id): static
    {
        if (is_null($riseup_course_id)) {
            array_push($this->openAPINullablesSetToNull, 'riseup_course_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('riseup_course_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['riseup_course_id'] = $riseup_course_id;

        return $this;
    }

    /**
     * Gets riseup_group_id
     *
     * @return int|null
     */
    public function getRiseupGroupId(): ?int
    {
        return $this->container['riseup_group_id'];
    }

    /**
     * Sets riseup_group_id
     *
     * @param int|null $riseup_group_id riseup_group_id
     *
     * @return $this
     */
    public function setRiseupGroupId(?int $riseup_group_id): static
    {
        if (is_null($riseup_group_id)) {
            array_push($this->openAPINullablesSetToNull, 'riseup_group_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('riseup_group_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['riseup_group_id'] = $riseup_group_id;

        return $this;
    }

    /**
     * Gets moodle_course_id
     *
     * @return int|null
     */
    public function getMoodleCourseId(): ?int
    {
        return $this->container['moodle_course_id'];
    }

    /**
     * Sets moodle_course_id
     *
     * @param int|null $moodle_course_id moodle_course_id
     *
     * @return $this
     */
    public function setMoodleCourseId(?int $moodle_course_id): static
    {
        if (is_null($moodle_course_id)) {
            array_push($this->openAPINullablesSetToNull, 'moodle_course_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('moodle_course_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['moodle_course_id'] = $moodle_course_id;

        return $this;
    }

    /**
     * Gets thinkific_course_id
     *
     * @return int|null
     */
    public function getThinkificCourseId(): ?int
    {
        return $this->container['thinkific_course_id'];
    }

    /**
     * Sets thinkific_course_id
     *
     * @param int|null $thinkific_course_id thinkific_course_id
     *
     * @return $this
     */
    public function setThinkificCourseId(?int $thinkific_course_id): static
    {
        if (is_null($thinkific_course_id)) {
            array_push($this->openAPINullablesSetToNull, 'thinkific_course_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('thinkific_course_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['thinkific_course_id'] = $thinkific_course_id;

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
     * @param string|null $lms_custom_url lms_custom_url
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
     * Gets visuel_url
     *
     * @return string|null
     */
    public function getVisuelUrl(): ?string
    {
        return $this->container['visuel_url'];
    }

    /**
     * Sets visuel_url
     *
     * @param string|null $visuel_url visuel_url
     *
     * @return $this
     */
    public function setVisuelUrl(?string $visuel_url): static
    {
        if (is_null($visuel_url)) {
            array_push($this->openAPINullablesSetToNull, 'visuel_url');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('visuel_url', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['visuel_url'] = $visuel_url;

        return $this;
    }

    /**
     * Gets document_presentation_url
     *
     * @return string|null
     */
    public function getDocumentPresentationUrl(): ?string
    {
        return $this->container['document_presentation_url'];
    }

    /**
     * Sets document_presentation_url
     *
     * @param string|null $document_presentation_url document_presentation_url
     *
     * @return $this
     */
    public function setDocumentPresentationUrl(?string $document_presentation_url): static
    {
        if (is_null($document_presentation_url)) {
            array_push($this->openAPINullablesSetToNull, 'document_presentation_url');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('document_presentation_url', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['document_presentation_url'] = $document_presentation_url;

        return $this;
    }

    /**
     * Gets public_url_catalogue
     *
     * @return string|null
     */
    public function getPublicUrlCatalogue(): ?string
    {
        return $this->container['public_url_catalogue'];
    }

    /**
     * Sets public_url_catalogue
     *
     * @param string|null $public_url_catalogue public_url_catalogue
     *
     * @return $this
     */
    public function setPublicUrlCatalogue(?string $public_url_catalogue): static
    {
        if (is_null($public_url_catalogue)) {
            array_push($this->openAPINullablesSetToNull, 'public_url_catalogue');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('public_url_catalogue', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['public_url_catalogue'] = $public_url_catalogue;

        return $this;
    }

    /**
     * Gets doc_type_catalogue_url
     *
     * @return string|null
     */
    public function getDocTypeCatalogueUrl(): ?string
    {
        return $this->container['doc_type_catalogue_url'];
    }

    /**
     * Sets doc_type_catalogue_url
     *
     * @param string|null $doc_type_catalogue_url doc_type_catalogue_url
     *
     * @return $this
     */
    public function setDocTypeCatalogueUrl(?string $doc_type_catalogue_url): static
    {
        if (is_null($doc_type_catalogue_url)) {
            array_push($this->openAPINullablesSetToNull, 'doc_type_catalogue_url');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('doc_type_catalogue_url', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['doc_type_catalogue_url'] = $doc_type_catalogue_url;

        return $this;
    }

    /**
     * Gets competences_list
     *
     * @return mixed[]|null
     */
    public function getCompetencesList(): ?array
    {
        return $this->container['competences_list'];
    }

    /**
     * Sets competences_list
     *
     * @param mixed[]|null $competences_list competences_list
     *
     * @return $this
     */
    public function setCompetencesList(?array $competences_list): static
    {
        if (is_null($competences_list)) {
            throw new InvalidArgumentException('non-nullable competences_list cannot be null');
        }
        $this->container['competences_list'] = $competences_list;

        return $this;
    }

    /**
     * Gets certification_complete_code
     *
     * @return string|null
     */
    public function getCertificationCompleteCode(): ?string
    {
        return $this->container['certification_complete_code'];
    }

    /**
     * Sets certification_complete_code
     *
     * @param string|null $certification_complete_code certification_complete_code
     *
     * @return $this
     */
    public function setCertificationCompleteCode(?string $certification_complete_code): static
    {
        if (is_null($certification_complete_code)) {
            array_push($this->openAPINullablesSetToNull, 'certification_complete_code');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('certification_complete_code', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['certification_complete_code'] = $certification_complete_code;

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
     * @param bool|null $blocs_competences_modifiables Sur EDOF, les blocs de compétences pourront être personnalisés au niveau de chaque dossier. `null` quand le module n'a pas de bloc de compétences.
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
     * Gets moyenne_satisfaction
     *
     * @return string|null
     */
    public function getMoyenneSatisfaction(): ?string
    {
        return $this->container['moyenne_satisfaction'];
    }

    /**
     * Sets moyenne_satisfaction
     *
     * @param string|null $moyenne_satisfaction moyenne_satisfaction
     *
     * @return $this
     */
    public function setMoyenneSatisfaction(?string $moyenne_satisfaction): static
    {
        if (is_null($moyenne_satisfaction)) {
            array_push($this->openAPINullablesSetToNull, 'moyenne_satisfaction');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('moyenne_satisfaction', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['moyenne_satisfaction'] = $moyenne_satisfaction;

        return $this;
    }

    /**
     * Gets satisfaction_nb_avis
     *
     * @return string|null
     */
    public function getSatisfactionNbAvis(): ?string
    {
        return $this->container['satisfaction_nb_avis'];
    }

    /**
     * Sets satisfaction_nb_avis
     *
     * @param string|null $satisfaction_nb_avis satisfaction_nb_avis
     *
     * @return $this
     */
    public function setSatisfactionNbAvis(?string $satisfaction_nb_avis): static
    {
        if (is_null($satisfaction_nb_avis)) {
            array_push($this->openAPINullablesSetToNull, 'satisfaction_nb_avis');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('satisfaction_nb_avis', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['satisfaction_nb_avis'] = $satisfaction_nb_avis;

        return $this;
    }

    /**
     * Gets satisfaction_nb_total
     *
     * @return string|null
     */
    public function getSatisfactionNbTotal(): ?string
    {
        return $this->container['satisfaction_nb_total'];
    }

    /**
     * Sets satisfaction_nb_total
     *
     * @param string|null $satisfaction_nb_total satisfaction_nb_total
     *
     * @return $this
     */
    public function setSatisfactionNbTotal(?string $satisfaction_nb_total): static
    {
        if (is_null($satisfaction_nb_total)) {
            array_push($this->openAPINullablesSetToNull, 'satisfaction_nb_total');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('satisfaction_nb_total', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['satisfaction_nb_total'] = $satisfaction_nb_total;

        return $this;
    }

    /**
     * Gets taux_reponse
     *
     * @return int|null
     */
    public function getTauxReponse(): ?int
    {
        return $this->container['taux_reponse'];
    }

    /**
     * Sets taux_reponse
     *
     * @param int|null $taux_reponse taux_reponse
     *
     * @return $this
     */
    public function setTauxReponse(?int $taux_reponse): static
    {
        if (is_null($taux_reponse)) {
            throw new InvalidArgumentException('non-nullable taux_reponse cannot be null');
        }
        $this->container['taux_reponse'] = $taux_reponse;

        return $this;
    }

    /**
     * Gets taux_reussite
     *
     * @return string|null
     */
    public function getTauxReussite(): ?string
    {
        return $this->container['taux_reussite'];
    }

    /**
     * Sets taux_reussite
     *
     * @param string|null $taux_reussite taux_reussite
     *
     * @return $this
     */
    public function setTauxReussite(?string $taux_reussite): static
    {
        if (is_null($taux_reussite)) {
            array_push($this->openAPINullablesSetToNull, 'taux_reussite');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('taux_reussite', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['taux_reussite'] = $taux_reussite;

        return $this;
    }

    /**
     * Gets modules_inclus
     *
     * @return mixed[]|null
     */
    public function getModulesInclus(): ?array
    {
        return $this->container['modules_inclus'];
    }

    /**
     * Sets modules_inclus
     *
     * @param mixed[]|null $modules_inclus modules_inclus
     *
     * @return $this
     */
    public function setModulesInclus(?array $modules_inclus): static
    {
        if (is_null($modules_inclus)) {
            throw new InvalidArgumentException('non-nullable modules_inclus cannot be null');
        }
        $this->container['modules_inclus'] = $modules_inclus;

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
     * @param bool|null $eligible_cpf Présent uniquement si la gestion CPF est activée sur le compte.
     *
     * @return $this
     */
    public function setEligibleCpf(?bool $eligible_cpf): static
    {
        if (is_null($eligible_cpf)) {
            throw new InvalidArgumentException('non-nullable eligible_cpf cannot be null');
        }
        $this->container['eligible_cpf'] = $eligible_cpf;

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
     * @param float|null $prix_edof Présent uniquement si la gestion CPF est activée sur le compte.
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
     * @param bool|null $frais_certif_inclus Présent uniquement si la gestion CPF est activée sur le compte.
     *
     * @return $this
     */
    public function setFraisCertifInclus(?bool $frais_certif_inclus): static
    {
        if (is_null($frais_certif_inclus)) {
            throw new InvalidArgumentException('non-nullable frais_certif_inclus cannot be null');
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
     * @param float|null $frais_anpec Présent uniquement si la gestion CPF est activée sur le compte.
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
     * @param string|null $detail_frais_anpec Présent uniquement si la gestion CPF est activée sur le compte.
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
     * @param string|null $langue Présent uniquement si la gestion CPF est activée sur le compte.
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
        $this->container['langue'] = $langue;

        return $this;
    }

    /**
     * Gets objectif_general_id
     *
     * @return int|null
     */
    public function getObjectifGeneralId(): ?int
    {
        return $this->container['objectif_general_id'];
    }

    /**
     * Sets objectif_general_id
     *
     * @param int|null $objectif_general_id Présent uniquement si la gestion CPF est activée sur le compte.
     *
     * @return $this
     */
    public function setObjectifGeneralId(?int $objectif_general_id): static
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
        $this->container['objectif_general_id'] = $objectif_general_id;

        return $this;
    }

    /**
     * Gets niveau_entree_id
     *
     * @return int|null
     */
    public function getNiveauEntreeId(): ?int
    {
        return $this->container['niveau_entree_id'];
    }

    /**
     * Sets niveau_entree_id
     *
     * @param int|null $niveau_entree_id Présent uniquement si la gestion CPF est activée sur le compte.
     *
     * @return $this
     */
    public function setNiveauEntreeId(?int $niveau_entree_id): static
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
        $this->container['niveau_entree_id'] = $niveau_entree_id;

        return $this;
    }

    /**
     * Gets type_parcours_id
     *
     * @return int|null
     */
    public function getTypeParcoursId(): ?int
    {
        return $this->container['type_parcours_id'];
    }

    /**
     * Sets type_parcours_id
     *
     * @param int|null $type_parcours_id Présent uniquement si la gestion CPF est activée sur le compte.
     *
     * @return $this
     */
    public function setTypeParcoursId(?int $type_parcours_id): static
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
        $this->container['type_parcours_id'] = $type_parcours_id;

        return $this;
    }

    /**
     * Gets codes_modalites_admission
     *
     * @return string[]|null
     */
    public function getCodesModalitesAdmission(): ?array
    {
        return $this->container['codes_modalites_admission'];
    }

    /**
     * Sets codes_modalites_admission
     *
     * @param string[]|null $codes_modalites_admission Présent uniquement si la gestion CPF est activée sur le compte.
     *
     * @return $this
     */
    public function setCodesModalitesAdmission(?array $codes_modalites_admission): static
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
     * Gets centres
     *
     * @return \Dbout\DendreoSdk\Model\CentresDeFormation[]|null
     */
    public function getCentres(): ?array
    {
        return $this->container['centres'];
    }

    /**
     * Sets centres
     *
     * @param \Dbout\DendreoSdk\Model\CentresDeFormation[]|null $centres Présent uniquement avec `include=centres`. Centres de formation où le module est visible : tous les centres quand `global_visible` vaut `true`. Renvoyé seulement si le compte gère plusieurs centres de formation.
     *
     * @return $this
     */
    public function setCentres(?array $centres): static
    {
        if (is_null($centres)) {
            throw new InvalidArgumentException('non-nullable centres cannot be null');
        }
        $this->container['centres'] = $centres;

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
     * @param bool|null $concerned_by_passeport_prevention Présent uniquement si l'option « Passeport de prévention » est activée sur au moins un centre de formation du compte. Module concerné par la déclaration au Passeport de prévention. `null` : non renseigné.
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
     * @param string|null $type_document_delivre Présent uniquement si l'option « Passeport de prévention » est activée sur au moins un centre de formation du compte. Type de document délivré au Passeport de prévention, `attestation_formation` (Attestation de formation) ou `justificatif_reussite` (Justificatif de réussite) : toujours `justificatif_reussite` quand le module porte une certification RS avec code, sinon le type enregistré.
     *
     * @return $this
     */
    public function setTypeDocumentDelivre(?string $type_document_delivre): static
    {
        if (is_null($type_document_delivre)) {
            throw new InvalidArgumentException('non-nullable type_document_delivre cannot be null');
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
     * @param string|null $type_jdr Présent uniquement si l'option « Passeport de prévention » est activée sur au moins un centre de formation du compte. Type du justificatif de réussite : `DIPLOME` (Diplôme), `TITRE` (Titre), `HABILITATION` (Habilitation) ou `CERTIFICAT` (Certificat).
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
     * @param string|null $nom_jdr Présent uniquement si l'option « Passeport de prévention » est activée sur au moins un centre de formation du compte. Nom du justificatif de réussite.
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
     * @param string|null $mode_obtention_jdr Présent uniquement si l'option « Passeport de prévention » est activée sur au moins un centre de formation du compte. Mode d'obtention du justificatif de réussite : `PAR_ADMISSION` (Par admission) ou `PAR_SCORING` (Par notation).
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
        $this->container['mode_obtention_jdr'] = $mode_obtention_jdr;

        return $this;
    }

    /**
     * Gets competences_rome
     *
     * @return \Dbout\DendreoSdk\Model\CompetenceRome[]|null
     */
    public function getCompetencesRome(): ?array
    {
        return $this->container['competences_rome'];
    }

    /**
     * Sets competences_rome
     *
     * @param \Dbout\DendreoSdk\Model\CompetenceRome[]|null $competences_rome Présent uniquement avec `include=competences_rome`. Compétences ROME du module pour le Passeport de prévention, triées par code. Sur un module composé, celles de ses sous-modules, sans doublon.
     *
     * @return $this
     */
    public function setCompetencesRome(?array $competences_rome): static
    {
        if (is_null($competences_rome)) {
            throw new InvalidArgumentException('non-nullable competences_rome cannot be null');
        }
        $this->container['competences_rome'] = $competences_rome;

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


