<?php
/**
 * Open Source Social Network
 *
 * @package   Open Source Social Network
 * @author    OSSN Core Team <info@openteknik.com>
 * @copyright 2014 iNFORMATIKON TECHNOLOGIES
 * @license   General Public Licence http://www.opensource-socialnetwork.org/licence
 * @link      http://www.opensource-socialnetwork.org/licence
 */
$fr = array(
		'videos'                                        => 'Vidéos',
		'video:com'                                     => 'Vidéos',
		'video:com:fields:requred'                      => 'Veuillez remplir tous les champs',
		'video:com:title'                               => 'Titre',
		'video:com:description'                         => 'Description',
		'video:com:file'                                => 'Choisir un fichier',
		'video:com:save'                                => 'Enregistrer',
		'video:com:add'                                 => 'Ajouter une vidéo',
		'video:com:uploaded'                            => 'La vidéo a été enregistrée',
		'video:com:upload:failed'                       => 'Échec du téléversement de la vidéo',
		'video:com:invalid'                             => 'Vidéo invalide',
		'video:com:deleted'                             => 'La vidéo a été supprimée',
		'video:com:delete:fail'                         => 'Échec de la suppression de la vidéo',
		'video:com:delete'                              => 'Supprimer',
		'video:com:edit'                                => 'Modifier',
		'video:com:saved'                               => 'La vidéo a été enregistrée',
		'video:com:save:failed'                         => "Échec de l'enregistrement de la vidéo",
		'video:com:wall:added'                          => 'A créé une nouvelle vidéo %s',
		'video:com:all'                                 => 'Toutes les vidéos du site',
		'video:com:mine'                                => 'Mes vidéos',
		'video:com:add'                                 => 'Ajouter une vidéo',
		'video:com:users:videos'                        => 'Vidéos de %s',

		'video:com:ffmpeg:path'                         => "Chemin de l'outil FFMPEG",
		'video:com:ffmpeg:path:note'                    => 'Si vous êtes sur un serveur Linux, les outils ffmpeg se trouvent généralement dans le répertoire /usr/bin/. Entrez simplement le répertoire où se trouve le binaire ffmpeg.',
		'video:ffmpeg:input:empty'                      => 'Veuillez remplir tous les champs',
		'video:ffmpeg:path:saved'                       => 'Chemin enregistré avec succès',
		'video:ffmpeg:path:save:error'                  => "Impossible d'enregistrer le chemin, erreur interne apparente.",

		'video:com:ffmpeg:found'                        => 'Binaire FFMPEG trouvé dans %s',
		'video:com:ffmpeg:notfound'                     => 'Binaire FFMPEG introuvable',

		'video:com:ffmpeg:status'                       => 'Statut FFMPEG',
		'video:com:mp4:files'                           => "Votre format vidéo n'est pas pris en charge",

		'video:com:upload:conversion:failed'            => 'Échec de la conversion de la vidéo',
		'video:com:uploading'                           => 'Téléversement :',
		'video:com:converting'                          => 'Conversion :',
		'video:group'                                   => 'Groupe',
		'video:com:upgrade:note'                        => 'Veuillez mettre à jour votre composant vidéo en cliquant sur le bouton ci-dessous',
		'ossn:notifications:comments:entity:file:video' => '%s a commenté la vidéo',
		'ossn:notifications:like:entity:file:video'     => '%s a aimé votre vidéo',

		'video:com:ffmpeg:compression:value'            => 'Valeur de compression (35 par défaut)',
		'video:com:ffmpeg:compress:text'                => 'Valeur comprise entre 1 et 50 ; une valeur plus basse signifie une meilleure qualité vidéo. Nous vous suggérons de conserver la valeur par défaut pour réduire la charge sur la mémoire système.',
		'video:com:ffmpeg:time:value'                   => 'Durée maximale de la vidéo (30 s par défaut)',
		'video:com:ffmpeg:time:text'                    =>
		'Limite de temps maximale de la vidéo en secondes, minimum 10 secondes. Nous vous suggérons de la garder aussi courte que possible. Une vidéo plus longue consomme davantage de RAM et ralentit le site. Nous vous conseillons de ne pas dépasser 120 secondes.',
		'video:com:maxfilesize'                         => 'Taille maximale %s Mo',
		'video:com:formats'                             => 'Formats autorisés (.mov, .mp4)',
		'video:com:uploadtime'                          => 'Cette vidéo sera raccourcie à une durée maximale de %s secondes.',
		'video:com:converion:cron:failed'               => 'La conversion de cette vidéo a échoué !',
		'video:com:converion:cron:process'              => 'Cette vidéo est en cours de conversion !',
		'video:com:converion:cron:pending'              => 'Nous convertissons votre vidéo ! Vous pouvez continuer à naviguer ou quitter cette page. Elle sera publiée automatiquement dès que la conversion sera terminée.',
		'video:com:pending'                             => 'En attente',
		'video:com:cronjob'                             => 'Tâche CRON de conversion',
		'video:com:cronjob:text'                        =>
		"Une tâche CRON est requise pour convertir les vidéos en arrière-plan. Vous pouvez demander à votre hébergeur d'ajouter la tâche cron à votre compte d'hébergement. Vous pouvez remplacer /usr/bin/php par le chemin réel des binaires PHP.",
		'video:watch'                                   => 'Regarder',
		'video:watch:autoplay'                          => 'Lecture automatique de la vidéo suivante',
		'video:watch:autoplay:txt'                      => "Activez cette option pour lire automatiquement la vidéo suivante dans la file d'attente.",
		'video:watch:btn:playsound'                     => 'Cliquer pour lire avec le son',
);
ossn_register_languages('fr', $fr);
