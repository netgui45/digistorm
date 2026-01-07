<template>
	<div id="page" v-if="identifiant !== '' && role === 'utilisateur'">
		<div id="compte">
			<header>
				<div id="conteneur-header">
					<a id="logo" :href="hote" />

					<div id="titre">
						<span class="titre">{{ $t('monCompte') }}</span>
					</div>

					<div id="parametres">
						<span class="parametres" role="button" :tabindex="definirTabIndex()" :title="$t('afficherParametres')" @click="afficherModaleParametres" @keydown.enter="afficherModaleParametres"><i class="material-icons">settings</i></span>
						<span class="deconnexion" role="button" :tabindex="definirTabIndex()" :title="$t('seDeconnecter')" @click="seDeconnecter" @keydown.enter="seDeconnecter"><i class="material-icons">power_settings_new</i></span>
					</div>
				</div>
			</header>

			<div id="onglets" class="ascenseur">
				<div class="onglet" role="button" :tabindex="definirTabIndex()" :class="{'actif': onglet === 'contenus-crees'}" @click="modifierOnglet('contenus-crees')" @keydown.enter="modifierOnglet('contenus-crees')">
					<span>{{ $t('contenusCrees') }}</span>
					<span class="badge">{{ interactions.length }}</span>
				</div>
				<div class="onglet" role="button" :tabindex="definirTabIndex()" :class="{'actif': onglet === 'contenus-favoris'}" @click="modifierOnglet('contenus-favoris')" @keydown.enter="modifierOnglet('contenus-favoris')">
					<span>{{ $t('favoris') }}</span>
					<span class="badge">{{ favoris.length }}</span>
				</div>
				<div class="onglet" role="button" :tabindex="definirTabIndex()" v-for="(item, indexItem) in dossiers" :class="{'actif': onglet === item.id}" @click="modifierOnglet(item.id)" @keydown.enter="modifierOnglet(item.id)" :key="'dossier_' + indexItem">
					<span>{{ item.nom }}</span>
					<span class="badge">{{ item.contenus.length }}</span>
					<div class="menu-dossier">
						<span class="bouton" role="button" :tabindex="definirTabIndex()" :title="$t('modifierDossier')" @click="afficherModaleModifierDossier($event, item.id)" @keydown.enter="afficherModaleModifierDossier($event, item.id)"><i class="material-icons">edit</i></span>
						<span class="bouton supprimer" role="button" :tabindex="definirTabIndex()" :title="$t('supprimerDossier')" @click="afficherModaleConfirmation($event, item.id, 'supprimer-dossier')" @keydown.enter="afficherModaleConfirmation($event, item.id, 'supprimer-dossier')"><i class="material-icons">delete</i></span>
					</div>
				</div>
				<div class="onglet" role="button" :tabindex="definirTabIndex()" :class="{'actif': onglet === 'contenus-corbeille'}" @click="modifierOnglet('contenus-corbeille')" @keydown.enter="modifierOnglet('contenus-corbeille')">
					<span>{{ $t('corbeille') }}</span>
					<span class="badge">{{ corbeille.length }}</span>
				</div>
				<span class="bouton-ajouter" role="button" :tabindex="definirTabIndex()" @click="afficherModaleAjouterDossier" @keydown.enter="afficherModaleAjouterDossier">{{ $t('ajouterDossier') }}</span>
			</div>

			<div id="conteneur" class="ascenseur">
				<div class="section">
					<div id="boutons">
						<span id="bouton-creer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleCreer" @keydown.enter="afficherModaleCreer">{{ $t('creer') }}</span>
						<span id="bouton-importer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleImporter" @keydown.enter="afficherModaleImporter">{{ $t('importer') }}</span>
					</div>
					<div id="filtrer">
						<div class="rechercher">
							<span><i class="material-icons">search</i></span>
							<input type="search" v-model="requete" :placeholder="$t('rechercher')">
						</div>
						<div class="filtrer">
							<span><i class="material-icons">sort</i></span>
							<select id="champ-filtrer" @change="modifierFiltre($event.target.value)">
								<option value="date-desc" :selected="filtre === 'date-desc'">{{ $t('dateDesc') }}</option>
								<option value="date-asc" :selected="filtre === 'date-asc'">{{ $t('dateAsc') }}</option>
								<option value="alpha-desc" :selected="filtre === 'alpha-desc'">{{ $t('alphaDesc') }}</option>
								<option value="alpha-asc" :selected="filtre === 'alpha-asc'">{{ $t('alphaAsc') }}</option>
							</select>
						</div>
					</div>
					<div id="actions-dossier" v-if="onglet !== 'contenus-crees' && onglet !== 'contenus-favoris' && onglet !== 'contenus-corbeille'">
						<div class="conteneur">
							<label>{{ $t('actionsDossier') }}</label>
							<span role="button" :tabindex="definirTabIndex()" class="bouton" :title="$t('modifierDossier')" @click="afficherModaleModifierDossier($event, onglet)" @keydown.enter="afficherModaleModifierDossier($event, onglet)"><i class="material-icons">edit</i></span>
							<span role="button" :tabindex="definirTabIndex()" class="bouton supprimer" :title="$t('supprimerDossier')" @click="afficherModaleConfirmation($event, onglet, 'supprimer-dossier')" @keydown.enter="afficherModaleConfirmation($event, onglet, 'supprimer-dossier')"><i class="material-icons">delete</i></span>
						</div>
					</div>
					<div class="interactions" v-if="contenus.length > 0 && requete === ''">
						<div :id="'interaction-' + interaction.code" class="interaction" :class="{'ouvert': interaction.statut === 'ouvert'}" v-for="(interaction, indexInteraction) in contenus" :key="'interaction_' + indexInteraction">
							<a class="type" :href="'/c/' + interaction.code">
								<span>{{ interaction.type.substring(0, 1) }}</span>
							</a>
							<a class="meta" :href="'/c/' + interaction.code">
								<span class="titre">{{ interaction.titre }} - {{ interaction.code }}</span>
								<span class="dossier" v-if="verifierDossier(interaction.code) && (onglet === 'contenus-crees' || onglet === 'contenus-favoris')"> (📁 {{ verifierTitreDossier(interaction.code) }})</span>
								<span class="date"> - {{ $t('creeLe') }} {{ $formaterDate(interaction.date, langue) }}</span>
							</a>
							<div class="actions">
								<span class="ajouter-favori" role="button" :tabindex="definirTabIndex()" @click="ajouterFavori(interaction)" @keydown.enter="ajouterFavori(interaction)" :title="$t('ajouterFavori')" v-if="!listeFavoris.includes(interaction.code) && onglet !== 'contenus-corbeille'"><i class="material-icons">star_outline</i></span>
								<span class="supprimer-favori" role="button" :tabindex="definirTabIndex()" @click="supprimerFavori(interaction.code)" @keydown.enter="supprimerFavori(interaction.code)" :title="$t('supprimerFavori')" v-else-if="listeFavoris.includes(interaction.code) && onglet !== 'contenus-corbeille'"><i class="material-icons">star</i></span>
								<span class="deplacer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleDeplacer(interaction.code)" @keydown.enter="afficherModaleDeplacer(interaction.code)" :title="$t('ajouterDansDossier')" :class="{'actif': verifierDossier(interaction.code)}" v-if="dossiers.length > 0 && onglet !== 'contenus-corbeille'"><i class="material-icons">drive_file_move</i></span>
								<span class="dupliquer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleConfirmation($event, interaction.code, 'dupliquer')" @keydown.enter="afficherModaleConfirmation($event, interaction.code, 'dupliquer')" :title="$t('dupliquer')" v-if="onglet !== 'contenus-corbeille'"><i class="material-icons">content_copy</i></span>
								<span class="exporter" role="button" :tabindex="definirTabIndex()" @click="afficherModaleConfirmation($event, interaction.code, 'exporter')" @keydown.enter="afficherModaleConfirmation($event, interaction.code, 'exporter')" :title="$t('exporter')" v-if="onglet !== 'contenus-corbeille'"><i class="material-icons">get_app</i></span>
								<span class="restaurer" role="button" :tabindex="definirTabIndex()" @click="restaurer(interaction)" @keydown.enter="restaurer(interaction)" :title="$t('restaurer')" v-if="onglet === 'contenus-corbeille'"><i class="material-icons">restore_from_trash</i></span>
								<span class="supprimer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleConfirmation($event, interaction.code, 'supprimer')" @keydown.enter="afficherModaleConfirmation($event, interaction.code, 'supprimer')" :title="$t('supprimer')" v-if="onglet === 'contenus-corbeille'"><i class="material-icons">delete</i></span>
								<span class="supprimer" role="button" :tabindex="definirTabIndex()" @click="mettreCorbeille(interaction)" @keydown.enter="mettreCorbeille(interaction)" :title="$t('supprimer')" v-else><i class="material-icons">delete</i></span>
							</div>
						</div>
					</div>
					<div class="vide" v-else-if="contenus.length === 0 && requete === ''">
						{{ $t('aucuneInteraction') }}
					</div>
					<div class="interactions" v-else-if="resultats.length > 0 && requete !== ''">
						<div :id="'interaction-' + interaction.code" class="interaction" :class="{'ouvert': interaction.statut === 'ouvert'}" v-for="(interaction, indexInteraction) in resultats" :key="'interaction_' + indexInteraction">
							<a class="type" :href="'/c/' + interaction.code">
								<span>{{ interaction.type.substring(0, 1) }}</span>
							</a>
							<a class="meta" :href="'/c/' + interaction.code">
								<span class="titre">{{ interaction.titre }} - {{ interaction.code }}</span>
								<span class="dossier" v-if="verifierDossier(interaction.code) && (onglet === 'contenus-crees' || onglet === 'contenus-favoris')"> (📁 {{ verifierTitreDossier(interaction.code) }})</span>
								<span class="date"> - {{ $t('creeLe') }} {{ $formaterDate(interaction.date, langue) }}</span>
							</a>
							<div class="actions">
								<span class="ajouter-favori" role="button" :tabindex="definirTabIndex()" @click="ajouterFavori(interaction)" @keydown.enter="ajouterFavori(interaction)" :title="$t('ajouterFavori')" v-if="!listeFavoris.includes(interaction.code) && onglet !== 'contenus-corbeille'"><i class="material-icons">star_outline</i></span>
								<span class="supprimer-favori" role="button" :tabindex="definirTabIndex()" @click="supprimerFavori(interaction.code)" @keydown.enter="supprimerFavori(interaction.code)" :title="$t('supprimerFavori')" v-else-if="listeFavoris.includes(interaction.code) && onglet !== 'contenus-corbeille'"><i class="material-icons">star</i></span>
								<span class="deplacer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleDeplacer(interaction.code)" @keydown.enter="afficherModaleDeplacer(interaction.code)" :title="$t('ajouterDansDossier')" :class="{'actif': verifierDossier(interaction.code)}" v-if="dossiers.length > 0 && onglet !== 'contenus-corbeille'"><i class="material-icons">drive_file_move</i></span>
								<span class="dupliquer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleConfirmation($event, interaction.code, 'dupliquer')" @keydown.enter="afficherModaleConfirmation($event, interaction.code, 'dupliquer')" :title="$t('dupliquer')" v-if="onglet !== 'contenus-corbeille'"><i class="material-icons">content_copy</i></span>
								<span class="exporter" role="button" :tabindex="definirTabIndex()" @click="afficherModaleConfirmation($event, interaction.code, 'exporter')" @keydown.enter="afficherModaleConfirmation($event, interaction.code, 'exporter')" :title="$t('exporter')" v-if="onglet !== 'contenus-corbeille'"><i class="material-icons">get_app</i></span>
								<span class="restaurer" role="button" :tabindex="definirTabIndex()" @click="restaurer(interaction)" @keydown.enter="restaurer(interaction)" :title="$t('restaurer')" v-if="onglet === 'contenus-corbeille'"><i class="material-icons">restore_from_trash</i></span>
								<span class="supprimer" role="button" :tabindex="definirTabIndex()" @click="afficherModaleConfirmation($event, interaction.code, 'supprimer')" @keydown.enter="afficherModaleConfirmation($event, interaction.code, 'supprimer')" :title="$t('supprimer')" v-if="onglet === 'contenus-corbeille'"><i class="material-icons">delete</i></span>
								<span class="supprimer" role="button" :tabindex="definirTabIndex()" @click="mettreCorbeille(interaction)" @keydown.enter="mettreCorbeille(interaction)" :title="$t('supprimer')" v-else><i class="material-icons">delete</i></span>
							</div>
						</div>
					</div>
					<div class="vide" v-else-if="resultats.length === 0 && requete !== ''">
						{{ $t('aucunResultat') }}
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-if="modale === 'parametres' || modale === 'motdepasse'">
			<div id="modale-parametres" class="modale" role="dialog" v-if="modale === 'parametres'">
				<header>
					<span class="titre">{{ $t('parametresCompte') }}</span>
					<span class="fermer" role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" @click="fermerModaleParametres" @keydown.enter="fermerModaleParametres"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<label>{{ $t('langue') }}</label>
						<div class="langue">
							<span role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" :class="{'selectionne': langue === 'fr'}" @click="modifierLangue('fr')" @keydown.enter="modifierLangue('fr')">FR</span>
							<span role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" :class="{'selectionne': langue === 'es'}" @click="modifierLangue('es')" @keydown.enter="modifierLangue('es')">ES</span>
							<span role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" :class="{'selectionne': langue === 'it'}" @click="modifierLangue('it')" @keydown.enter="modifierLangue('it')">IT</span>
							<span role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" :class="{'selectionne': langue === 'en'}" @click="modifierLangue('en')" @keydown.enter="modifierLangue('en')">EN</span>
						</div>
						<label for="nom">{{ $t('nomOuPseudo') }}</label>
						<input id="nom" type="text" :value="nom">
						<label for="email">{{ $t('email') }}</label>
						<input id="email" type="text" :value="email">
						<div class="actions modifier">
							<span class="bouton" role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" @click="modifierInformations" @keydown.enter="modifierInformations">{{ $t('enregistrer') }}</span>
						</div>
						<label>{{ $t('motDePasse') }}</label>
						<div class="actions modifier">
							<span class="bouton" role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" @click="afficherModaleMotDePasse" @keydown.enter="afficherModaleMotDePasse">{{ $t('modifierMotDePasse') }}</span>
						</div>
						<label>{{ $t('supprimerCompte') }}</label>
						<div class="actions supprimer">
							<span class="bouton" role="button" :tabindex="modaleConfirmation === '' && message === '' ? 0 : -1" @click="afficherModaleConfirmation($event, '', 'supprimer-compte')" @keydown.enter="afficherModaleConfirmation($event, '', 'supprimer-compte')">{{ $t('supprimer') }}</span>
						</div>
					</div>
				</div>
			</div>
			<div id="modale-motdepasse" class="modale" role="dialog" v-else-if="modale === 'motdepasse'">
				<header>
					<span class="titre">{{ $t('modifierMotDePasse') }}</span>
					<span class="fermer" role="button" :tabindex="message === '' ? 0 : -1" @click="fermerModaleMotDePasse" @keydown.enter="fermerModaleMotDePasse"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<label for="champ-motdepasse-actuel">{{ $t('motDePasseActuel') }}</label>
						<input id="champ-motdepasse-actuel" type="password" maxlength="48" v-model="motDePasse">
						<label for="champ-nouveau-motdepasse">{{ $t('nouveauMotDePasse') }}</label>
						<input id="champ-nouveau-motdepasse" type="password" maxlength="48" v-model="nouveauMotDePasse">
						<label for="champ-confirmation-motdepasse">{{ $t('confirmationNouveauMotDePasse') }}</label>
						<input id="champ-confirmation-motdepasse" type="password" maxlength="48" v-model="confirmationNouveauMotDePasse" @keydown.enter="modifierMotDePasse">
						<div class="actions">
							<span class="bouton" role="button" :tabindex="message === '' ? 0 : -1" @click="modifierMotDePasse" @keydown.enter="modifierMotDePasse">{{ $t('modifier') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-else-if="modale === 'creer'">
			<div id="modale-creer" class="modale" role="dialog">
				<header>
					<span class="titre">{{ $t('creerInteraction') }}</span>
					<span class="fermer" role="button" :tabindex="message === '' ? 0 : -1" @click="fermerModaleCreer" @keydown.enter="fermerModaleCreer"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<label for="champ-titre">{{ $t('titre') }}</label>
						<input id="champ-titre" type="text" v-model="titre" @keydown.enter="creer">
						<label for="champ-type-interaction">{{ $t('typeInteraction') }}</label>
						<select id="champ-type-interaction" value="Sondage" @change="type = $event.target.value">
							<option value="Sondage">{{ $t('sondage') }}</option>
							<option value="Questionnaire">{{ $t('questionnaire') }}</option>
							<option value="Remue-méninges">{{ $t('remueMeninges') }}</option>
							<option value="Nuage-de-mots">{{ $t('nuageDeMots') }}</option>
						</select>
						<div class="actions">
							<span class="bouton" role="button" :tabindex="message === '' ? 0 : -1" @click="creer" @keydown.enter="creer" v-if="!chargementModale">{{ $t('creer') }}</span>
							<div class="conteneur-chargement" v-else>
								<div class="chargement" />
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-else-if="modale === 'importer'">
			<div id="modale-importer" class="modale" role="dialog">
				<header>
					<span class="titre">{{ $t('importerInteraction') }}</span>
					<span class="fermer" role="button" :tabindex="message === '' ? 0 : -1" @click="fermerModaleImporter" @keydown.enter="fermerModaleImporter"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<div class="conteneur-interrupteur" v-if="progressionImport === 0">
							<span>{{ $t('importerResultats') }}</span>
							<label class="bouton-interrupteur" :tabindex="message === '' ? 0 : -1" @keydown.enter="activerInput('importer-resultats')">
								<input id="importer-resultats" type="checkbox" :checked="parametresImport.resultats" @change="modifierParametresImport($event, 'resultats')">
								<span class="barre" />
							</label>
						</div>
						<label for="importer-interaction" class="bouton" role="button" :tabindex="message === '' ? 0 : -1" @keydown.enter="activerInput('importer-interaction')" v-if="progressionImport === 0">{{ $t('selectionnerArchive') }}</label>
						<input id="importer-interaction" type="file" style="display: none" accept=".zip" @change="importer">
						<div class="conteneur-chargement progression" v-if="progressionImport > 0">
							<progress class="barre-progression" max="100" :value="progressionImport" />
							<div class="chargement" />
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-else-if="modale === 'deplacer'">
			<div id="modale-deplacer" class="modale" role="dialog">
				<header>
					<span class="titre">{{ $t('ajouterDansDossier') }}</span>
					<span class="fermer" role="button" :tabindex="message === '' ? 0 : -1" @click="fermerModaleDeplacer" @keydown.enter="fermerModaleDeplacer"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<label for="champ-dossier-actuel">{{ $t('dossierActuel') }}</label>
						<input id="champ-dossier-actuel" type="text" :value="$t('aucunDossier')" disabled v-if="dossierActuel.id === 'aucun'">
						<input id="champ-dossier-actuel" type="text" :value="dossierActuel.nom" disabled v-else>
						<label for="champ-dossier">{{ $t('dossierDestination') }}</label>
						<select id="champ-dossier">
							<option value="aucun" v-if="dossierActuel.id !== 'aucun'">{{ $t('aucunDossier') }}</option>
							<template v-for="(item, indexItem) in dossiers">
								<option v-if="dossierActuel.id !== item.id" :value="item.id" :key="'dossier_' + indexItem">{{ item.nom }}</option>
							</template>
						</select>
						<div class="actions">
							<span class="bouton" role="button" :tabindex="message === '' ? 0 : -1" @click="deplacer" @keydown.enter="deplacer">{{ $t('valider') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-else-if="modale === 'ajouter-dossier'">
			<div id="modale-ajouter-dossier" class="modale" role="dialog">
				<header>
					<span class="titre">{{ $t('ajouterDossier') }}</span>
					<span class="fermer" role="button" :tabindex="message === '' ? 0 : -1" @click="fermerModaleAjouterDossier" @keydown.enter="fermerModaleAjouterDossier"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<label for="champ-nom-dossier">{{ $t('nomDossier') }}</label>
						<input id="champ-nom-dossier" type="text" maxlength="48" :value="dossier" @input="dossier = $event.target.value" @keydown.enter="ajouterDossier">
						<div class="actions">
							<span class="bouton" role="button" :tabindex="message === '' ? 0 : -1" @click="ajouterDossier" @keydown.enter="ajouterDossier">{{ $t('valider') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-else-if="modale === 'modifier-dossier'">
			<div id="modale-modifier-dossier" class="modale" role="dialog">
				<header>
					<span class="titre">{{ $t('modifierDossier') }}</span>
					<span class="fermer" role="button" :tabindex="message === '' ? 0 : -1" @click="fermerModaleModifierDossier" @keydown.enter="fermerModaleModifierDossier"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<label for="champ-nom-dossier">{{ $t('nomDossier') }}</label>
						<input id="champ-nom-dossier" type="text" maxlength="48" :value="dossier" @input="dossier = $event.target.value" @keydown.enter="modifierDossier">
						<div class="actions">
							<span class="bouton" role="button" :tabindex="message === '' ? 0 : -1" @click="modifierDossier" @keydown.enter="modifierDossier">{{ $t('valider') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-if="modaleConfirmation !== ''">
			<div id="modale-confirmation" class="modale" role="dialog">
				<div class="conteneur">
					<div class="contenu">
						<p v-html="$t('confirmationDupliquerInteraction')" v-if="modaleConfirmation === 'dupliquer'" />
						<p v-html="$t('confirmationExporterInteraction')" v-else-if="modaleConfirmation === 'exporter'" />
						<p v-html="$t('confirmationSupprimerInteraction')" v-else-if="modaleConfirmation === 'supprimer'" />
						<p v-html="$t('confirmationSupprimerCompte')" v-else-if="modaleConfirmation === 'supprimer-compte'" />
						<p v-html="$t('confirmationSupprimerDossier')" v-else-if="modaleConfirmation === 'supprimer-dossier'" />
						<div class="actions">
							<span role="button" class="bouton" :tabindex="message === '' ? 0 : -1" @click="fermerModaleConfirmation" @keydown.enter="fermerModaleConfirmation">{{ $t('non') }}</span>
							<span role="button" class="bouton" :tabindex="message === '' ? 0 : -1" @click="dupliquer" @keydown.enter="dupliquer" v-if="modaleConfirmation === 'dupliquer'">{{ $t('oui') }}</span>
							<span role="button" class="bouton" :tabindex="message === '' ? 0 : -1" @click="exporter" @keydown.enter="exporter" v-else-if="modaleConfirmation === 'exporter'">{{ $t('oui') }}</span>
							<span role="button" class="bouton" :tabindex="message === '' ? 0 : -1" @click="supprimer" @keydown.enter="supprimer" v-else-if="modaleConfirmation === 'supprimer'">{{ $t('oui') }}</span>
							<span role="button" class="bouton" :tabindex="message === '' ? 0 : -1" @click="supprimerCompte" @keydown.enter="supprimerCompte" v-else-if="modaleConfirmation === 'supprimer-compte'">{{ $t('oui') }}</span>
							<span class="bouton" role="button" :tabindex="message === '' ? 0 : -1" @click="supprimerDossier" @keydown.enter="supprimerDossier" v-else-if="modaleConfirmation === 'supprimer-dossier'">{{ $t('oui') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<Notification :notification="notification" @fermer="notification = ''" v-if="notification !== ''" />

		<Message :message="message" @elementPrecedent="definirElementPrecedent" @fermer="fermerMessage" v-if="message !== ''" />

		<Chargement v-if="chargement" />

		<ChargementPage v-if="chargementPage" />
	</div>
</template>

<script>
import axios from 'axios'
import fileSaver from 'file-saver'
const { saveAs } = fileSaver
import ChargementPage from '#root/components/chargement-page.vue'
import Chargement from '#root/components/chargement.vue'
import Message from '#root/components/message.vue'
import Notification from '#root/components/notification.vue'

export default {
	name: 'Utilisateur',
	components: {
		ChargementPage,
		Chargement,
		Message,
		Notification,
	},
	data () {
		return {
			chargementPage: true,
			chargement: false,
			message: '',
			notification: '',
			modale: '',
			chargementModale: false,
			titre: '',
			type: 'Sondage',
			progressionImport: 0,
			modaleConfirmation: '',
			motDePasse: '',
			nouveauMotDePasse: '',
			confirmationNouveauMotDePasse: '',
			requete: '',
			resultats: [],
			parametresImport: {
				resultats: false
			},
			onglet: 'contenus-crees',
			contenus: [],
			contenuId: '',
			dossier: '',
			dossierId: '',
			dossierActuel: {},
			listeFavoris: [],
			elementPrecedent: null,
			hote: this.$pageContext.pageProps.hote,
			identifiant: this.$pageContext.pageProps.identifiant,
			nom: this.$pageContext.pageProps.nom,
			email: this.$pageContext.pageProps.email,
			langue: this.$pageContext.pageProps.langue,
			role: this.$pageContext.pageProps.role,
			interactions: this.$pageContext.pageProps.interactions,
			favoris: this.$pageContext.pageProps.favoris,
			corbeille: this.$pageContext.pageProps.corbeille,
			dossiers: this.$pageContext.pageProps.dossiers,
			filtre: this.$pageContext.pageProps.filtre
		}
	},
	watch: {
		onglet: function (onglet) {
			let contenus = []
			if (onglet === 'contenus-crees') {
				contenus = JSON.parse(JSON.stringify(this.interactions))
			} else if (onglet === 'contenus-favoris') {
				contenus = JSON.parse(JSON.stringify(this.favoris))
			} else if (onglet === 'contenus-corbeille') {
				contenus = JSON.parse(JSON.stringify(this.corbeille))
			} else {
				let listeContenus = []
				this.dossiers.forEach(function (dossier) {
					if (dossier.id === onglet) {
						listeContenus = dossier.contenus
					}
				})
				this.interactions.forEach(function (contenu) {
					if (listeContenus.includes(contenu.code)) {
						contenus.push(contenu)
					}
				})
			}
			this.contenus = contenus
			this.requete = ''
			this.filtrer(this.filtre)
		},
		requete: function () {
			this.rechercher()
		}
	},
	created () {
		this.$i18n.locale = this.langue
		this.filtrer(this.filtre)
	},
	mounted () {
		document.getElementsByTagName('html')[0].setAttribute('lang', this.langue)

		this.contenus = this.interactions
		const favoris = []
		this.favoris.forEach(function (favori) {
			favoris.push(favori.code)
		})
		this.listeFavoris = favoris

		setTimeout(function () {
			this.chargementPage = false
		}.bind(this), 300)

		document.addEventListener('keydown', this.gererClavier, false)
	},
	beforeUnmount () {
		document.removeEventListener('keydown', this.gererClavier, false)
	},
	methods: {
		activerInput (id) {
			document.querySelector('#' + id).click()
		},
		definirTabIndex () {
			return this.modale === '' && this.message === '' && this.modaleConfirmation === '' ? 0 : -1
		},
		afficherModaleParametres () {
			this.modale = 'parametres'
			this.$nextTick(function () {
				document.querySelector('.modale .fermer').focus()
			})
		},
		fermerModaleParametres () {
			this.modale = ''
			this.$nextTick(function () {
				document.querySelector('#parametres .parametres').focus()
			})
		},
		afficherModaleCreer () {
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'creer'
			this.$nextTick(function () {
				document.querySelector('#modale-creer input').focus()
			})
		},
		fermerModaleCreer () {
			this.modale = ''
			this.titre = ''
			this.type = 'Sondage'
			this.gererFocus()
		},
		creer () {
			if (this.titre.trim() !== '' && this.type !== '') {
				this.chargementModale = true
				const onglets = ['contenus-crees', 'contenus-favoris', 'contenus-corbeille']
				let dossierId = ''
				if (this.onglet !== '' && !onglets.includes(this.onglet)) {
					dossierId = this.onglet
				}
				axios.post(this.hote + '/api/creer-interaction', {
					identifiant: this.identifiant,
					titre: this.titre.trim(),
					type: this.type,
					dossier: dossierId
				}).then(function (reponse) {
					const donnees = reponse.data
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'non_autorise') {
						this.chargementModale = false
						this.message = this.$t('actionNonAutorisee')
					} else if (donnees === 'erreur') {
						this.chargementModale = false
						this.message = this.$t('erreurCommunicationServeur')
					} else if (donnees === 'existe_deja') {
						this.chargementModale = false
						this.message = this.$t('interactionExisteDeja')
					} else {
						window.location.href = '/c/' + donnees.code
					}
				}.bind(this)).catch(function () {
					this.chargementModale = false
					this.fermerModaleCreer()
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			} else if (this.titre.trim() === '') {
				this.message = this.$t('completerChampTitre')
			} else if (this.type === '') {
				this.message = this.$t('selectionnerTypeInteraction')
			}
		},
		afficherModaleImporter () {
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'importer'
			this.$nextTick(function () {
				document.querySelector('.modale .fermer').focus()
			})
		},
		modifierParametresImport (event, type) {
			this.parametresImport[type] = event.target.checked
		},
		importer () {
			const champ = document.querySelector('#importer-interaction')
			const extension = champ.files[0].name.substring(champ.files[0].name.lastIndexOf('.') + 1).toLowerCase()
			if (champ.files && champ.files[0] && extension === 'zip') {
				const formulaire = new FormData()
				formulaire.append('parametres', JSON.stringify(this.parametresImport))
				formulaire.append('fichier', champ.files[0])
				axios.post(this.hote + '/api/importer-interaction', formulaire, {
					headers: {
						'Content-Type': 'multipart/form-data'
					},
					onUploadProgress: function (progression) {
						const pourcentage = parseInt(Math.round((progression.loaded * 100) / progression.total))
						this.progressionImport = pourcentage
					}.bind(this)
				}).then(function (reponse) {
					this.fermerModaleImporter()
					const donnees = reponse.data
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'erreur') {
						this.message = this.$t('erreurCommunicationServeur')
					} else if (donnees === 'existe_deja') {
						this.message = this.$t('interactionExisteDeja')
					} else if (donnees === 'donnees_corrompues') {
						this.message = this.$t('donneesCorrompuesImport')
					} else {
						this.interactions.push(donnees)
						this.contenus.push(donnees)
						this.filtrer(this.filtre)
						this.$nextTick(function () {
							if (document.querySelector('#interaction-' + donnees.code + ' a.meta')) {
								document.querySelector('#interaction-' + donnees.code + ' a.meta').focus()
							}
						}.bind(this))
						this.notification = this.$t('interactionImportee')
					}
				}.bind(this)).catch(function () {
					this.fermerModaleImporter()
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			} else {
				this.message = this.$t('formatFichierPasAccepte')
				champ.value = ''
			}
		},
		fermerModaleImporter () {
			this.modale = ''
			this.parametresImport.resultats = false
			this.progressionImport = 0
			document.querySelector('#importer-interaction').value = ''
			this.gererFocus()
		},
		afficherModaleConfirmation (event, id, type) {
			event.preventDefault()
			event.stopPropagation()
			if (type === 'supprimer-dossier') {
				this.dossierId = id
			} else if (type !== 'supprimer-compte') {
				this.code = id
			}
			this.elementPrecedent = (document.activeElement || document.body)
			this.modaleConfirmation = type
			this.$nextTick(function () {
				document.querySelector('#modale-confirmation .bouton').focus()
			})
		},
		fermerModaleConfirmation () {
			this.modaleConfirmation = ''
			this.code = ''
			this.dossierId = ''
			this.gererFocus()
		},
		ajouterFavori (interaction) {
			this.chargement = true
			axios.post(this.hote + '/api/ajouter-favori', {
				code: interaction.code,
				identifiant: this.identifiant
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else if (donnees === 'favori_ajoute') {
					this.favoris.push(interaction)
					this.listeFavoris.push(interaction.code)
					this.notification = this.$t('interactionAjouteeFavoris')
					this.$nextTick(function () {
						document.querySelector('#interaction-' + interaction.code + ' .supprimer-favori').focus()
					})
				} else {
					this.message = this.$t('erreurAjoutFavori')
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		supprimerFavori (code) {
			this.chargement = true
			axios.post(this.hote + '/api/supprimer-favori', {
				code: code,
				identifiant: this.identifiant
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else if (donnees === 'favori_supprime') {
					this.favoris.forEach(function (favori, indexFavori) {
						if (favori.code === code) {
							this.favoris.splice(indexFavori, 1)
						}
					}.bind(this))
					this.listeFavoris.forEach(function (favori, indexFavori) {
						if (favori === code) {
							this.listeFavoris.splice(indexFavori, 1)
						}
					}.bind(this))
					if (this.onglet === 'contenus-favoris') {
						this.contenus.forEach(function (contenu, indexContenu) {
							if (contenu.code === code) {
								this.contenus.splice(indexContenu, 1)
							}
						}.bind(this))
						this.resultats.forEach(function (resultat, indexResultat) {
							if (resultat.code === code) {
								this.resultats.splice(indexResultat, 1)
							}
						}.bind(this))
					}
					this.notification = this.$t('interactionSupprimeeFavoris')
					this.$nextTick(function () {
						if (document.querySelector('#interaction-' + code + ' .ajouter-favori')) {
							document.querySelector('#interaction-' + code + ' .ajouter-favori').focus()
						}
					})
				} else {
					this.message = this.$t('erreurSuppressionFavoris')
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		verifierDossier (code) {
			let codeDansDossier = false
			this.dossiers.forEach(function (dossier) {
				if (dossier.contenus.includes(parseInt(code))) {
					codeDansDossier = true
				}
			})
			return codeDansDossier
		},
		verifierTitreDossier (code) {
			let titreDossier = ''
			this.dossiers.forEach(function (dossier) {
				if (dossier.contenus.includes(parseInt(code))) {
					titreDossier = dossier.nom
				}
			})
			return titreDossier
		},
		afficherModaleDeplacer (code) {
			this.contenuId = parseInt(code)
			let dossierActuel = { id: 'aucun', nom: '' }
			this.dossiers.forEach(function (dossier) {
				if (dossier.contenus.includes(this.contenuId)) {
					dossierActuel = { id: dossier.id, nom: dossier.nom }
				}
			}.bind(this))
			this.dossierActuel = dossierActuel
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'deplacer'
			this.$nextTick(function () {
				document.querySelector('.modale select').focus()
			})
		},
		deplacer () {
			const destination = document.querySelector('#champ-dossier').value
			if (destination !== this.dossierActuel.id) {
				this.chargement = true
				this.modale = ''
				axios.post(this.hote + '/api/deplacer-interaction', {
					code: this.contenuId,
					destination: destination,
					identifiant: this.identifiant
				}).then(function (reponse) {
					this.chargement = false
					const donnees = reponse.data
					if (donnees === 'erreur') {
						this.message = this.$t('erreurCommunicationServeur')
					} else if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'non_autorise') {
						this.message = this.$t('actionNonAutorisee')
					} else if (donnees === 'interaction_deplacee') {
						this.dossiers.forEach(function (dossier, indexDossier) {
							if (dossier.contenus.includes(this.contenuId)) {
								const index = dossier.contenus.indexOf(this.contenuId)
								this.dossiers[indexDossier].contenus.splice(index, 1)
							}
							if (dossier.id === destination) {
								this.dossiers[indexDossier].contenus.push(this.contenuId)
							}
						}.bind(this))
						if (this.onglet === this.dossierActuel.id) {
							this.contenus.forEach(function (contenu, indexContenu) {
								if (contenu.code === this.contenuId) {
									this.contenus.splice(indexContenu, 1)
								}
							}.bind(this))
							this.resultats.forEach(function (contenu, indexContenu) {
								if (contenu.code === this.contenuId) {
									this.resultats.splice(indexContenu, 1)
								}
							}.bind(this))
						}
						this.notification = this.$t('interactionDeplacee')
						this.fermerModaleDeplacer()
					}
				}.bind(this)).catch(function () {
					this.chargement = false
					this.fermerModaleDeplacer()
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			}
		},
		fermerModaleDeplacer () {
			this.modale = ''
			this.contenuId = ''
			this.dossierActuel = {}
			this.gererFocus()
		},
		dupliquer () {
			this.modaleConfirmation = ''
			this.chargement = true
			const onglets = ['contenus-crees', 'contenus-favoris', 'contenus-corbeille']
			let dossierId = ''
			if (this.onglet !== '' && !onglets.includes(this.onglet)) {
				dossierId = this.onglet
			}
			axios.post(this.hote + '/api/dupliquer-interaction', {
				code: this.code,
				identifiant: this.identifiant,
				dossier: dossierId
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'erreur') {
					this.message = this.$t('erreurCommunicationServeur')
				} else if (donnees === 'erreur_code') {
					this.message = this.$t('codeNonValide')
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else {
					this.interactions.push(donnees)
					if (dossierId !== '') {
						this.contenus.push(donnees)
						this.dossiers.forEach(function (dossier, indexDossier) {
							if (dossier.id === dossierId) {
								this.dossiers[indexDossier].contenus.push(parseInt(donnees.code))
							}
						}.bind(this))
					} else {
						this.onglet = 'contenus-crees'
					}
					this.filtrer(this.filtre)
					this.$nextTick(function () {
						if (document.querySelector('#interaction-' + donnees.code + ' a.meta')) {
							document.querySelector('#interaction-' + donnees.code + ' a.meta').focus()
						}
					}.bind(this))
					this.notification = this.$t('interactionDupliquee')
					this.code = ''
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		exporter () {
			this.modaleConfirmation = ''
			this.chargement = true
			axios.post(this.hote + '/api/exporter-interaction', {
				code: this.code,
				identifiant: this.identifiant,
				admin: ''
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'erreur') {
					this.message = this.$t('erreurCommunicationServeur')
				} else if (donnees === 'erreur_donnees') {
					this.message = this.$t('aucuneDonneesExport')
				} else if (donnees === 'erreur_code') {
					this.message = this.$t('codeNonValide')
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else {
					saveAs('/temp/' + donnees, this.code + '.zip')
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		restaurer (interaction) {
			this.chargement = true
			const code = interaction.code
			axios.post(this.hote + '/api/restaurer-interaction', {
				code: code,
				identifiant: this.identifiant
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else if (donnees === 'interraction_restauree') {
					this.interactions.push(interaction)
					this.corbeille.forEach(function (interaction, index) {
						if (interaction.code === code) {
							if (interaction.favori === true) {
								this.favoris.push(interaction)
								this.listeFavoris.push(code)
							}
							if (interaction.dossier !== '') {
								this.dossiers.forEach(function (dossier, indexDossier) {
									if (dossier.id === interaction.dossier) {
										this.dossiers[indexDossier].contenus.push(code)
									}
								}.bind(this))
							}
							this.corbeille.splice(index, 1)
						}
					}.bind(this))
					this.contenus.forEach(function (interaction, index) {
						if (interaction.code === code) {
							this.contenus.splice(index, 1)
						}
					}.bind(this))
					this.resultats.forEach(function (interaction, index) {
						if (interaction.code === code) {
							this.resultats.splice(index, 1)
						}
					}.bind(this))
					this.filtrer(this.filtre)
					this.notification = this.$t('interactionRestauree')
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		mettreCorbeille (interaction) {
			this.chargement = true
			const code = interaction.code
			axios.post(this.hote + '/api/mettre-a-la-corbeille', {
				code: code,
				identifiant: this.identifiant
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else if (donnees === 'interraction_supprimee') {
					interaction.favori = false
					interaction.dossier = ''
					this.favoris.forEach(function (favori, indexFavori) {
						if (favori.code === code) {
							this.favoris.splice(indexFavori, 1)
							interaction.favori = true
						}
					}.bind(this))
					this.dossiers.forEach(function (dossier, index) {
						if (dossier.contenus.includes(parseInt(code))) {
							const indexContenu = dossier.contenus.indexOf(parseInt(code))
							this.dossiers[index].contenus.splice(indexContenu, 1)
							interaction.dossier = dossier.id
						}
					}.bind(this))
					this.corbeille.push(interaction)
					this.interactions.forEach(function (interaction, index) {
						if (interaction.code === code) {
							this.interactions.splice(index, 1)
						}
					}.bind(this))
					this.contenus.forEach(function (interaction, index) {
						if (interaction.code === code) {
							this.contenus.splice(index, 1)
						}
					}.bind(this))
					this.listeFavoris.forEach(function (favori, indexFavori) {
						if (favori === code) {
							this.listeFavoris.splice(indexFavori, 1)
						}
					}.bind(this))
					this.resultats.forEach(function (interaction, index) {
						if (interaction.code === code) {
							this.resultats.splice(index, 1)
						}
					}.bind(this))
					this.filtrer(this.filtre)
					this.notification = this.$t('interactionMiseCorbeille')
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		supprimer () {
			this.modaleConfirmation = ''
			this.chargement = true
			axios.post(this.hote + '/api/supprimer-interaction', {
				identifiant: this.identifiant,
				code: this.code,
				admin: ''
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'erreur') {
					this.message = this.$t('erreurCommunicationServeur')
				} else if (donnees === 'erreur_code') {
					this.message = this.$t('codeNonValide')
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else {
					this.corbeille.forEach(function (interaction, index) {
						if (interaction.code === this.code) {
							this.corbeille.splice(index, 1)
						}
					}.bind(this))
					this.contenus.forEach(function (interaction, index) {
						if (interaction.code === this.code) {
							this.contenus.splice(index, 1)
						}
					}.bind(this))
					this.resultats.forEach(function (interaction, index) {
						if (interaction.code === this.code) {
							this.resultats.splice(index, 1)
						}
					}.bind(this))
					this.notification = this.$t('interactionSupprimee')
					this.code = ''
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		rechercher () {
			const resultats = this.contenus.filter(function (element) {
				return element.titre.toLowerCase().includes(this.requete.toLowerCase())
			}.bind(this))
			this.resultats = resultats
		},
		filtrer (filtre) {
			let interactions = this.contenus
			if (this.requete !== '') {
				interactions = this.resultats
			}
			switch (filtre) {
			case 'date-asc':
				interactions.sort(function (a, b) {
					const dateA = new Date(a.date).getTime()
					const dateB = new Date(b.date).getTime()
					return dateA > dateB ? 1 : -1
				})
				break
			case 'date-desc':
				interactions.sort(function (a, b) {
					const dateA = new Date(a.date).getTime()
					const dateB = new Date(b.date).getTime()
					return dateA < dateB ? 1 : -1
				})
				break
			case 'alpha-asc':
				interactions.sort(function (a, b) {
					const a1 = a.titre.toLowerCase()
					const b1 = b.titre.toLowerCase()
					return a1 < b1 ? -1 : a1 > b1 ? 1 : 0
				})
				break
			case 'alpha-desc':
				interactions.sort(function (a, b) {
					const a1 = a.titre.toLowerCase()
					const b1 = b.titre.toLowerCase()
					return a1 > b1 ? -1 : a1 < b1 ? 1 : 0
				})
				break
			}
			if (this.requete === '') {
				this.contenus = interactions
			} else {
				this.resultats = interactions
			}
		},
		modifierFiltre (filtre) {
			if (this.filtre !== filtre) {
				this.chargement = true
				axios.post(this.hote + '/api/modifier-filtre', {
					identifiant: this.identifiant,
					filtre: filtre
				}).then(function (reponse) {
					this.chargement = false
					const donnees = reponse.data
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'non_autorise') {
						this.message = this.$t('actionNonAutorisee')
					} else if (donnees === 'erreur') {
						this.message = this.$t('erreurCommunicationServeur')
					} else {
						this.filtrer(filtre)
						this.filtre = filtre
						this.notification = this.$t('filtreModifie')
					}
				}.bind(this)).catch(function () {
					this.chargement = false
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			}
		},
		modifierInformations () {
			const nom = document.querySelector('#nom').value.trim()
			const email = document.querySelector('#email').value.trim()
			if ((nom !== '' && nom !== this.nom) || (email !== '' && email !== this.email)) {
				if (email !== '' && this.$verifierEmail(email) === false) {
					this.message = this.$t('erreurEmail')
					return false
				}
				this.chargement = true
				axios.post(this.hote + '/api/modifier-informations-utilisateur', {
					identifiant: this.identifiant,
					nom: nom,
					email: email
				}).then(function (reponse) {
					this.chargement = false
					const donnees = reponse.data
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'non_autorise') {
						this.message = this.$t('actionNonAutorisee')
					} else if (donnees === 'erreur') {
						this.message = this.$t('erreurCommunicationServeur')
					} else {
						this.nom = nom
						this.email = email
						this.notification = this.$t('informationsModifiees')
					}
				}.bind(this)).catch(function () {
					this.chargement = false
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			}
		},
		afficherModaleMotDePasse () {
			this.modale = 'motdepasse'
			this.$nextTick(function () {
				document.querySelector('.modale input').focus()
			})
		},
		modifierMotDePasse () {
			const motDePasse = this.motDePasse
			const nouveauMotDePasse = this.nouveauMotDePasse
			const confirmationNouveauMotDePasse = this.confirmationNouveauMotDePasse
			if (nouveauMotDePasse === confirmationNouveauMotDePasse) {
				this.modaleMotDePasse = false
				this.chargement = true
				axios.post(this.hote + '/api/modifier-mot-de-passe-utilisateur', {
					identifiant: this.identifiant,
					motdepasse: motDePasse,
					nouveaumotdepasse: nouveauMotDePasse
				}).then(function (reponse) {
					const donnees = reponse.data
					this.chargement = false
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'motdepasse_incorrect') {
						this.message = this.$t('motDePasseActuelPasCorrect')
					} else if (donnees === 'erreur') {
						this.message = this.$t('erreurCommunicationServeur')
					} else {
						this.notification = this.$t('motDePasseModifie')
						this.fermerModaleMotDePasse()
					}
				}.bind(this)).catch(function () {
					this.chargement = false
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			} else {
				this.message = this.$t('nouveauxMotsDePasseCorrespondentPas')
			}
		},
		fermerModaleMotDePasse () {
			this.modale = ''
			this.motDePasse = ''
			this.nouveauMotDePasse = ''
			this.confirmationNouveauMotDePasse = ''
			this.gererFocus()
		},
		modifierLangue (langue) {
			if (this.langue !== langue) {
				this.chargement = true
				axios.post(this.hote + '/api/modifier-langue-utilisateur', {
					identifiant: this.identifiant,
					langue: langue
				}).then(function (reponse) {
					const donnees = reponse.data
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else {
						this.$i18n.locale = langue
						document.getElementsByTagName('html')[0].setAttribute('lang', langue)
						this.langue = langue
						this.notification = this.$t('langueModifiee')
						this.chargement = false
					}
				}.bind(this)).catch(function () {
					this.chargement = false
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			}
		},
		modifierOnglet (onglet) {
			this.onglet = onglet
		},
		afficherModaleAjouterDossier () {
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'ajouter-dossier'
			this.$nextTick(function () {
				document.querySelector('#modale-ajouter-dossier input').focus()
			})
		},
		ajouterDossier () {
			if (this.dossier !== '') {
				this.modale = ''
				this.chargement = true
				axios.post(this.hote + '/api/ajouter-dossier', {
					dossier: this.dossier,
					identifiant: this.identifiant
				}).then(function (reponse) {
					this.chargement = false
					const donnees = reponse.data
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'non_autorise') {
						this.message = this.$t('actionNonAutorisee')
					} else if (donnees === 'erreur') {
						this.message = this.$t('erreurCommunicationServeur')
					} else {
						this.dossiers.push(donnees)
						this.notification = this.$t('dossierAjoute')
					}
					this.dossier = ''
				}.bind(this)).catch(function () {
					this.chargement = false
					this.dossier = ''
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			}
		},
		fermerModaleAjouterDossier () {
			this.modale = ''
			this.dossier = ''
			this.gererFocus()
		},
		afficherModaleModifierDossier (event, id) {
			event.preventDefault()
			event.stopPropagation()
			this.dossiers.forEach(function (dossier) {
				if (dossier.id === id) {
					this.dossier = dossier.nom
				}
			}.bind(this))
			this.dossierId = id
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'modifier-dossier'
			this.$nextTick(function () {
				document.querySelector('#modale-modifier-dossier input').focus()
			})
		},
		modifierDossier () {
			if (this.dossier !== '') {
				this.modale = ''
				this.chargement = true
				axios.post(this.hote + '/api/modifier-dossier', {
					dossier: this.dossier,
					dossierId: this.dossierId,
					identifiant: this.identifiant
				}).then(function (reponse) {
					this.chargement = false
					const donnees = reponse.data
					if (donnees === 'non_connecte') {
						window.location.href = '/'
					} else if (donnees === 'non_autorise') {
						this.message = this.$t('actionNonAutorisee')
					} else if (donnees === 'erreur') {
						this.message = this.$t('erreurCommunicationServeur')
					} else if (donnees === 'dossier_modifie') {
						this.dossiers.forEach(function (dossier, index) {
							if (dossier.id === this.dossierId) {
								this.dossiers[index].nom = this.dossier
							}
						}.bind(this))
						this.notification = this.$t('dossierModifie')
					}
					this.fermerModaleModifierDossier()
				}.bind(this)).catch(function () {
					this.chargement = false
					this.fermerModaleModifierDossier()
					this.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			}
		},
		fermerModaleModifierDossier () {
			this.modale = ''
			this.dossier = ''
			this.dossierId = ''
			this.gererFocus()
		},
		supprimerDossier () {
			this.modaleConfirmation = ''
			this.chargement = true
			axios.post(this.hote + '/api/supprimer-dossier', {
				dossierId: this.dossierId,
				identifiant: this.identifiant
			}).then(function (reponse) {
				this.chargement = false
				const donnees = reponse.data
				if (donnees === 'non_connecte') {
					window.location.href = '/'
				} else if (donnees === 'non_autorise') {
					this.message = this.$t('actionNonAutorisee')
				} else if (donnees === 'erreur') {
					this.message = this.$t('erreurCommunicationServeur')
				} else if (donnees === 'dossier_supprime') {
					this.dossiers.forEach(function (dossier, index) {
						if (dossier.id === this.dossierId) {
							this.dossiers.splice(index, 1)
						}
					}.bind(this))
					this.onglet = 'contenus-crees'
					this.notification = this.$t('dossierSupprime')
					this.dossierId = ''
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.dossierId = ''
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		supprimerCompte () {
			this.chargement = true
			axios.post(this.hote + '/api/supprimer-compte', {
				identifiant: this.identifiant,
				admin: ''
			}).then(function (reponse) {
				const donnees = reponse.data
				if (donnees === 'erreur') {
					this.chargement = false
					this.message = this.$t('erreurCommunicationServeur')
				} else if (donnees === 'non_autorise') {
					this.chargement = false
					this.message = this.$t('actionNonAutorisee')
				} else {
					window.location.href = '/'
				}
			}.bind(this)).catch(function () {
				this.chargement = false
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		seDeconnecter () {
			this.chargementPage = true
			axios.post(this.hote + '/api/se-deconnecter').then(function () {
				window.location.href = '/'
			}.bind(this)).catch(function () {
				this.message = this.$t('erreurCommunicationServeur')
			}.bind(this))
		},
		fermerMessage () {
			this.message = ''
			this.gererFocus()
		},
		definirElementPrecedent (element) {
			this.elementPrecedent = element
		},
		gererFocus () {
			if (this.elementPrecedent) {
				this.elementPrecedent.focus()
				this.elementPrecedent = null
			}
		},
		gererClavier (event) {
			if (event.key === 'Escape' && this.message !== '') {
				this.fermerMessage()
			} else if (event.key === 'Escape' && this.modaleConfirmation !== '') {
				this.fermerModaleConfirmation()
			} else if (event.key === 'Escape' && this.modale === 'parametres') {
				this.fermerModaleParametres()
			} else if (event.key === 'Escape' && this.modale === 'motdepasse') {
				this.fermerModaleMotDePasse()
			} else if (event.key === 'Escape' && this.modale === 'creer') {
				this.fermerModaleCreer()
			} else if (event.key === 'Escape' && this.modale === 'importer') {
				this.fermerModaleImporter()
			} else if (event.key === 'Escape' && this.modale === 'deplacer') {
				this.fermerModaleDeplacer()
			} else if (event.key === 'Escape' && this.modale === 'ajouter-dossier') {
				this.fermerModaleAjouterDossier()
			} else if (event.key === 'Escape' && this.modale === 'modifier-dossier') {
				this.fermerModaleModifierDossier()
			} else if (event.key === 'Escape' && this.modale !== '') {
				this.fermerModale()
			}
		}
	}
}
</script>

<style scoped>
#compte > header {
	display: flex;
	align-items: center;
	text-align: left;
	background: #242f3d;
	height: 40px;
	width: 100%;
	padding: 0;
	z-index: 100;
	position: relative;
}

#conteneur-header {
	display: flex;
	padding: 0 15px;
    margin: auto;
    width: 100%;
}

#titre {
	margin-left: 15px;
	color: #fff;
	letter-spacing: 0!important;
}

#parametres {
	display: flex;
	justify-content: flex-end;
	align-items: center;
	font-size: 24px;
	margin-left: 20px;
}

#parametres span {
	color: #fff;
	line-height: 1;
	cursor: pointer;
}

#parametres span:last-child {
	margin-left: 20px;
	color: #ff6259;
}

#conteneur {
	position: absolute;
    top: 40px;
	left: 300px;
	padding: 30px 15px;
	height: calc(100% - 40px);
	width: calc(100% - 300px);
	overflow: auto;
	-webkit-overflow-scrolling: touch;
}

#conteneur .section {
	width: 100%;
}

#boutons {
	display: flex;
	justify-content: center;
	flex-wrap: wrap;
	margin-bottom: 15px;
	padding: 0 1.5rem;
}

#bouton-importer,
#bouton-creer {
	display: inline-flex;
	justify-content: center;
	align-items: center;
	width: 150px;
    line-height: 1;
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
	padding: 0.75em 1em;
    border: 2px solid #00ced1;
	border-radius: 2em;
	margin-bottom: 15px;
	background: #46fbff;
	cursor: pointer;
    transition: all ease-in 0.1s;
}

#bouton-creer {
	margin-right: 1em;
}

#bouton-importer:hover,
#bouton-creer:hover {
	text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.2);
	background: #fff;
}

.vide {
	text-align: center;
	font-size: 16px;
    padding: 25px 0;
    border-top: 1px dotted #ddd;
    border-bottom: 1px dotted #ddd;
    margin: 25px 0 40px;
}

#filtrer {
	display: flex;
	justify-content: flex-end;
	align-items: center;
	margin-bottom: 30px;
	width: 100%;
}

#filtrer .rechercher,
#filtrer .filtrer {
	display: flex;
	align-items: center;
	width: calc(50% - 10px);
}

#filtrer .rechercher {
	margin-right: 20px;
}

#filtrer .filtrer span,
#filtrer .rechercher span {
	font-size: 24px;
	margin-right: 10px;
}

#filtrer .filtrer select,
#filtrer .rechercher input {
	width: calc(100% - 34px);
}

#filtrer select,
#filtrer input[type="search"] {
	font-size: 16px;
	border: 1px solid #ddd;
	border-radius: 4px;
	padding: 10px 15px;
	text-align: left;
}

#filtrer select {
	background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" height="14" viewBox="0 0 29 14" width="29"><path fill="%23000000" d="M9.37727 3.625l5.08154 6.93523L19.54036 3.625" /></svg>') center right no-repeat;
	padding-right: 30px;
}

#actions-dossier {
	display: flex;
	justify-content: flex-end;
	align-items: center;
	font-size: 16px;
	margin-bottom: 30px;
}

#actions-dossier .conteneur {
	display: flex;
	justify-content: flex-start;
	align-items: center;
	padding: 3px 10px;
	background: rgba(0, 0, 0, 0.25);
	border-radius: 4px;
}

#actions-dossier span {
	color: #fff;
	font-size: 24px;
	margin-left: 15px;
	cursor: pointer;
}

#actions-dossier span.supprimer {
	color: #ff6259;
	cursor: pointer;
}

.interactions {
	margin-bottom: 40px;
}

.interaction {
	border-top: 1px solid #ddd;
	padding: 20px 0;
	display: flex;
	align-items: center;
}

.interaction:last-child {
	border-bottom: 1px solid #ddd;
}

.interaction.ouvert .type {
	background: #232f3c;
	color: #fff;
}

.interaction .type {
	width: 40px;
	height: 40px;
	line-height: 40px;
	border-radius: 50%;
	background: #00ced1;
	text-align: center;
	font-weight: 700;
	font-size: 20px;
	margin-right: 15px;
}

.interaction .meta {
	flex-grow: 1;
}

.interaction .titre {
	font-size: 18px;
	font-weight: 700;
}

.interaction .date {
	font-size: 12px;
	color: #777;
}

.interaction .actions {
	display: flex;
	margin-left: 5px;
}

.interaction .actions span {
	margin-left: 15px;
	font-size: 24px;
	cursor: pointer;
}

.interaction .actions span.supprimer-favori {
	color: #fdcc33;
}

.interaction .actions span.supprimer {
	color: #ff6259;
}

.interaction .actions span.deplacer.actif {
	color: #e32f6c;
}

.progression .chargement {
	border-top: 4px solid #00ced1;
	margin-top: 10px;
}

#onglets {
	position: absolute;
    top: 40px;
	left: 0;
    height: calc(100% - 40px);
	width: 300px;
	padding: 30px 15px;
	border-right: 1px solid #ddd;
	overflow: auto;
	-webkit-overflow-scrolling: touch;
}

#onglets .onglet {
	position: relative;
	display: block;
	text-align: left;
	padding-bottom: 5px;
	margin-bottom: 20px;
	font-size: 18px;
	border-bottom: 3px solid transparent;
	cursor: pointer;
	user-select: none;
}

#onglets .onglet.actif {
	font-weight: 700;
	border-bottom: 3px solid #00ced1;
}

#onglets .bouton-ajouter {
	display: inline-block;
	font-weight: 700;
	font-size: 12px;
	text-transform: uppercase;
	height: 32px;
	line-height: 32px;
	padding: 0 20px;
	cursor: pointer;
	color: #001d1d;
	text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.1);
	background: #00ced1;
	border-radius: 5px;
	letter-spacing: 1px;
	text-indent: 1px;
	text-align: center;
	transition: all 0.1s ease-in;
	white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    width: 100%;
	margin-bottom: 30px;
	user-select: none;
}

#onglets .bouton-ajouter:hover {
	color: #fff;
	background: #001d1d;
}

#onglets .onglet .menu-dossier {
	visibility: hidden;
	position: absolute;
	color: #fff;
	top: -2.5px;
	right: 0;
	line-height: 1;
	font-size: 24px;
	padding: 3px 10px;
	background: rgba(0, 0, 0, 0.25);
	border-radius: 4px;
	opacity: 0;
	transition: opacity 0.25s ease-in-out;
}

#onglets .onglet:hover .menu-dossier {
	visibility: visible;
	opacity: 1;
}

#onglets .onglet .menu-dossier span.supprimer {
	color: #ff6259;
	cursor: pointer;
}

#onglets .onglet .menu-dossier span + span {
	margin-left: 7px;
}

#onglets .onglet > span {
	vertical-align: middle;
}

#onglets .onglet > span:first-child {
	margin-right: 7px;
}

#onglets .onglet .badge {
	display: inline-block;
	width: 20px;
	height: 20px;
	background: #e32f6c;
	border-radius: 50%;
	font-size: 12px;
	color: #fff;
	line-height: 20px;
	text-align: center;
	vertical-align: middle;
}

#modale-importer label.bouton {
	width: 100%;
	text-align: center;
	margin-bottom: 0;
}

#modale-importer .contenu {
	font-size: 0;
}

.modale .conteneur-interrupteur {
	display: flex;
	justify-content: space-between;
	margin-bottom: 20px;
	line-height: 22px;
}

.modale .conteneur-interrupteur > span {
	font-size: 16px;
}

.modale .bouton-interrupteur {
	position: relative;
	display: inline-block!important;
	width: 38px!important;
	height: 22px;
	margin: 0;
}

.modale .bouton-interrupteur input {
	opacity: 0;
	width: 0;
	height: 0;
}

.modale .bouton-interrupteur .barre {
	position: absolute;
	cursor: pointer;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background-color: #ccc;
	transition: 0.3s;
	border-radius: 30px;
}

.modale .bouton-interrupteur .barre:before {
	position: absolute;
	content: '';
	height: 16px;
	width: 16px;
	left: 3px;
	bottom: 3px;
	background-color: #fff;
	transition: 0.3s;
	border-radius: 50%;
}

.modale .bouton-interrupteur input:checked + .barre {
	background-color: #00ced1;
}

.modale .bouton-interrupteur input:focus + .barre {
	box-shadow: 0 0 1px #00ced1;
}

.modale .bouton-interrupteur input:checked + .barre:before {
	transform: translateX(16px);
}

#modale-confirmation {
	text-align: center;
	max-width: 500px;
}

#modale-confirmation .conteneur {
	padding: 30px 25px;
}

#modale-parametres .bouton {
	width: 100%;
}

#modale-parametres #nom {
	margin-bottom: 10px;
}

#modale-parametres .modifier {
	margin-bottom: 20px;
}

#modale-parametres .supprimer .bouton {
	color: #fff;
	background: #ff6259;
	margin-bottom: 0;
}

#modale-parametres .supprimer .bouton:hover {
	background: #d70b00;
}

@media screen and (orientation: landscape) and (max-height: 359px) {
	#modale-creer {
		height: 90%;
	}
}

@media screen and (orientation: landscape) and (max-height: 479px) {
	#modale-parametres,
	#modale-motdepasse {
		height: 90%;
	}
}

@media screen and (max-width: 399px) {
	#bouton-importer,
	#bouton-creer {
		width: 200px;
	}

	#bouton-creer {
		margin-right: 0;
	}

	#filtrer {
		flex-wrap: wrap;
	}

	#filtrer .rechercher {
		width: 100%;
		margin-right: 0;
		margin-bottom: 15px;
	}

	#filtrer .filtrer {
		width: 100%;
		margin-right: 0;
		margin-bottom: 15px;
	}
}

@media screen and (max-width: 599px) {
	.interaction {
		flex-wrap: wrap;
		padding: 20px 0 10px;
	}

	.interaction .actions {
		width: 100%;
		justify-content: space-around;
		margin-left: 0;
		margin-top: 20px;
		padding-top: 10px;
		border-top: 1px dotted #ddd;
	}

	.interaction .actions span {
		margin-left: 0;
	}
}

@media screen and (max-width: 1023px) {
	#onglets {
		height: 50px;
		width: 100%;
		display: flex;
		align-items: center;
		padding: 0 15px;
		border-bottom: 1px solid #ddd;
	}

	#onglets .onglet {
		text-align: left;
		padding-bottom: 0;
		margin-right: 20px;
		margin-bottom: 0;
		border-bottom: 3px solid transparent;
		flex: 0 0 auto;
		line-height: 1.5;
	}

	#onglets .onglet:hover .menu-dossier,
	#onglets .onglet .menu-dossier {
		display: none;
	}

	#onglets .bouton-ajouter {
		min-width: 200px;
		max-width: 250px;
		margin-bottom: 0!important;
	}

	#conteneur {
		position: absolute;
		top: 90px;
		left: 0;
		padding: 30px 15px;
		height: calc(100% - 90px);
		width: 100%;
	}
}

@media screen and (min-width: 1024px) and (max-width: 1439px) {
	#onglets {
		width: 230px;
	}

	#conteneur {
		left: 230px;
		width: calc(100% - 230px);
	}
}
</style>
