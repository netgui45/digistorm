<template>
	<div id="remue-meninges">
		<div id="parametres" class="section">
			<h2>{{ $t('parametres') }}</h2>
			<div class="conteneur-parametres">
				<div class="parametre">
					<h3>{{ $t('nomOuPseudo') }}</h3>
					<label class="bouton-radio" :tabindex="definirTabIndex()" @keydown.enter="activerInput('nom-obligatoire')">{{ $t('obligatoire') }}
						<input id="nom-obligatoire" type="radio" name="nom" :checked="options.nom === 'obligatoire'" @change="modifierParametres('nom', 'obligatoire')">
						<span class="coche" />
					</label>
					<label class="bouton-radio" :tabindex="definirTabIndex()" @keydown.enter="activerInput('nom-aleatoire')">{{ $t('aleatoire') }}
						<input id="nom-aleatoire" type="radio" name="nom" :checked="options.nom === 'aleatoire'" @change="modifierParametres('nom', 'aleatoire')">
						<span class="coche" />
					</label>
					<label class="bouton-radio" :tabindex="definirTabIndex()" @keydown.enter="activerInput('nom-facultatif')">{{ $t('facultatif') }}
						<input id="nom-facultatif" type="radio" name="nom" :checked="options.nom === 'facultatif'" @change="modifierParametres('nom', 'facultatif')">
						<span class="coche" />
					</label>
				</div>
				<div class="parametre">
					<h3>{{ $t('nombreReponsesLimite') }}</h3>
					<label class="bouton-radio" :tabindex="definirTabIndex()" @keydown.enter="activerInput('reponses-limitees-oui')">{{ $t('oui') }}
						<input id="reponses-limitees-oui" type="radio" name="reponses" :checked="options.messagesLimites === true" @change="modifierParametres('messagesLimites', true)">
						<span class="coche" />
					</label>
					<label class="bouton-radio" :tabindex="definirTabIndex()" @keydown.enter="activerInput('reponses-limitees-non')">{{ $t('non') }}
						<input id="reponses-limitees-non" type="radio" name="reponses" :checked="options.messagesLimites === false" @change="modifierParametres('messagesLimites', false)">
						<span class="coche" />
					</label>
				</div>
				<div class="parametre" v-if="options.messagesLimites === true">
					<h3>{{ $t('nombreMaximumReponses') }}</h3>
					<input type="number" name="nombre-reponses" :value="options.messages" :min="1" @change="modifierParametres('messages', $event.target.value)">
				</div>
			</div>
		</div>

		<div id="question" class="section">
			<h2>{{ $t('question') }}</h2>
			<div class="question">
				<div class="conteneur-textarea" :class="{'media': Object.keys(support).length > 0}">
					<TextareaAutosize v-model="question" :rows="1" :min-height="46" :max-height="94" :placeholder="$t('question')" />
				</div>
				<span class="actions" v-if="chargement === 'support'">
					<span class="conteneur-chargement">
						<span class="chargement" />
						<span class="progression">{{ progression }} %</span>
					</span>
				</span>
				<span class="actions" v-else-if="chargement !== 'support' && Object.keys(support).length === 0">
					<span role="button" :tabindex="definirTabIndex()" @click="afficherAjouterMedia" @keydown.enter="afficherAjouterMedia" :title="$t('ajouterSupport')"><i class="material-icons">library_add</i></span>
				</span>
				<span class="actions media" role="button" :tabindex="definirTabIndex()" v-else-if="chargement !== 'support' && Object.keys(support).length > 0 && support.lien && support.lien !== ''" @click="afficherMedia(support.lien, '', 'video')" @keydown.enter="afficherMedia(support.lien, '', 'video')" :title="$t('afficherSupport')" :style="{'background-image': 'url(' + support.vignette + ')'}" />
				<span class="actions media" role="button" :tabindex="definirTabIndex()" v-else-if="chargement !== 'support' && Object.keys(support).length > 0 && support.fichier && support.fichier !== '' && support.type === 'image'" @click="afficherMedia(definirCheminFichier(support.fichier), support.alt, 'image')" @keydown.enter="afficherMedia(definirCheminFichier(support.fichier), support.alt, 'image')" :title="$t('afficherSupport')" :style="{'background-image': 'url(' + definirCheminFichier(support.fichier) + ')'}" />
				<span class="actions media audio" role="button" :tabindex="definirTabIndex()" v-else-if="chargement !== 'support' && Object.keys(support).length > 0 && support.fichier && support.fichier !== '' && support.type === 'audio'" @click="afficherMedia(definirCheminFichier(support.fichier), '', 'audio')" @keydown.enter="afficherMedia(definirCheminFichier(support.fichier), '', 'audio')" :title="$t('afficherSupport')">
					<span><i class="material-icons">graphic_eq</i></span>
				</span>
			</div>
		</div>

		<div id="categories" class="section">
			<h2>{{ $t('categories') }}</h2>
			<p>{{ $t('ajouterCategories') }}</p>
			<draggable class="categories" v-model="categories" draggable=".categorie" handle=".poignee" filter=".desactive" :animation="150" :scroll="true" :force-fallback="true">
				<div :id="'categorie' + index" class="categorie" v-for="(categorie, index) in categories" :key="'categorie_' + index">
					<span class="poignee" :class="{'desactive': chargement.substring(0, 5) === 'image' || categories.length === 1}">
						<i class="material-icons">drag_indicator</i>
					</span>
					<div class="conteneur-textarea" :class="{'image': categorie.image !== ''}">
						<TextareaAutosize v-model="categorie.texte" :rows="1" :min-height="46" :max-height="94" :placeholder="$t('categorie') + ' ' + (index + 1)" />
					</div>
					<span class="actions" v-if="chargement === 'image' + index">
						<span class="conteneur-chargement">
							<span class="chargement" />
							<span class="progression">{{ progression }} %</span>
						</span>
						<span role="button" :tabindex="definirTabIndex()" @click="supprimerCategorie(index)" @keydown.enter="supprimerCategorie(index)" :class="{'desactive': categories.length === 1}" :title="$t('supprimerCategorie')"><i class="material-icons">delete</i></span>
					</span>
					<span class="actions" v-else-if="chargement !== 'image' + index && categorie.image === ''">
						<label :for="'televerser-image' + index" :tabindex="definirTabIndex()" @keydown.enter="activerInput('televerser-image' + index)" :title="$t('ajouterImage')"><i class="material-icons">add_photo_alternate</i></label>
						<input :id="'televerser-image' + index" type="file" @change="televerserImage(index)" style="display: none" accept=".jpg, .jpeg, .png, .gif">
						<span role="button" :tabindex="definirTabIndex()" @click="supprimerCategorie(index)" @keydown.enter="supprimerCategorie(index)" :class="{'desactive': categories.length === 1}" :title="$t('supprimerCategorie')"><i class="material-icons">delete</i></span>
					</span>
					<span class="actions" v-else-if="chargement !== 'image' + index && categorie.image !== ''">
						<span class="image" role="button" :tabindex="definirTabIndex()" @click="afficherImage(definirCheminFichier(categorie.image), categorie.alt, index)" @keydown.enter="afficherImage(definirCheminFichier(categorie.image), categorie.alt, index)" :title="$t('afficherImage')" :style="{'background-image': 'url(' + definirCheminFichier(categorie.image) + ')'}" />
						<span role="button" :tabindex="definirTabIndex()" @click="supprimerCategorie(index)" @keydown.enter="supprimerCategorie(index)" :class="{'desactive': categories.length === 1}" :title="$t('supprimerCategorie')"><i class="material-icons">delete</i></span>
					</span>
				</div>
			</draggable>

			<span id="ajouter" role="button" :tabindex="definirTabIndex()" :title="$t('ajouterCategorie')" @click="ajouterCategorie" @keydown.enter="ajouterCategorie" v-if="categories.length < 8"><i class="material-icons">add_circle_outline</i></span>
		</div>

		<div class="conteneur-modale" v-if="modale === 'ajouter-media' || modale === 'media' || modale === 'image'">
			<div id="modale-ajouter-media" class="modale" role="dialog" v-if="modale === 'ajouter-media'">
				<header>
					<span class="titre">{{ $t('ajouterMedia') }}</span>
					<span class="fermer" role="button" :tabindex="$parent.message === '' ? 0 : -1" @click="fermerModaleAjouterMedia" @keydown.enter="fermerModaleAjouterMedia"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu" v-if="chargement !== 'support'">
						<label for="champ-lien-video">{{ $t('lienVideo') }}</label>
						<div class="valider">
							<input id="champ-lien-video" type="text" v-model="lien" @keydown.enter="ajouterVideo">
							<span role="button" :tabindex="$parent.message === '' ? 0 : -1" :title="$t('valider')" class="bouton-secondaire" @click="ajouterVideo" @keydown.enter="ajouterVideo"><i class="material-icons">search</i></span>
						</div>
						<div class="separateur"><span>{{ $t('ou') }}</span></div>
						<label>{{ $t('fichierImageAudio') }}</label>
						<label for="selectionner-media" class="bouton" role="button" :tabindex="$parent.message === '' ? 0 : -1" @keydown.enter="activerInput('selectionner-media')">{{ $t('selectionnerFichier') }}</label>
						<input id="selectionner-media" type="file" @change="televerserMedia" style="display: none" accept=".jpg, .jpeg, .png, .gif, .mp3, .wav, .m4a, .ogg">
					</div>
					<div class="contenu" v-else>
						<div class="conteneur-chargement">
							<div class="chargement" />
						</div>
					</div>
				</div>
			</div>
			<div id="modale-media" class="modale" role="dialog" v-else-if="modale === 'media'">
				<header>
					<span class="titre" />
					<span class="fermer" role="button" :tabindex="$parent.message === '' ? 0 : -1" @click="fermerModaleMedia" @keydown.enter="fermerModaleMedia"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<img v-if="media.type === 'image'" :src="media.fichier" :alt="media.alt">
						<audio v-else-if="media.type === 'audio'" controls :src="media.fichier" />
						<div class="video" v-else-if="media.type === 'video'">
							<iframe :src="media.lien" allow="autoplay; fullscreen" />
						</div>
						<div class="texte-alt" v-if="media.type === 'image'">
							<label>{{ $t('texteAlternatif') }}</label>
							<div class="champ-texte-alt">
								<TextareaAutosize v-model="alt" :rows="1" :min-height="36" :max-height="72" />
							</div>
						</div>
						<div class="actions">
							<span class="bouton" role="button" :tabindex="$parent.message === '' ? 0 : -1" @click="afficherAjouterMedia" @keydown.enter="afficherAjouterMedia">{{ $t('modifier') }}</span>
							<span class="bouton" role="button" :tabindex="$parent.message === '' ? 0 : -1" @click="supprimerMedia" @keydown.enter="supprimerMedia">{{ $t('supprimer') }}</span>
						</div>
					</div>
				</div>
			</div>
			<div id="modale-image" class="modale" role="dialog" v-else-if="modale === 'image'">
				<header>
					<span class="titre" />
					<span class="fermer" role="button" :tabindex="$parent.message === '' ? 0 : -1" @click="fermerModaleImage" @keydown.enter="fermerModaleImage"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<img :src="image" :alt="alt">
						<div class="texte-alt">
							<label>{{ $t('texteAlternatif') }}</label>
							<div class="champ-texte-alt">
								<TextareaAutosize v-model="alt" :rows="1" :min-height="36" :max-height="72" />
							</div>
						</div>
						<div class="actions">
							<label :for="'televerser-image' + indexImage" class="bouton" role="button" :tabindex="$parent.message === '' ? 0 : -1" @keydown.enter="activerInput('televerser-image' + indexImage)">{{ $t('modifier') }}</label>
							<input :id="'televerser-image' + indexImage" type="file" @change="televerserImage(indexImage)" style="display: none" accept=".jpg, .jpeg, .png, .gif">
							<span class="bouton" role="button" :tabindex="$parent.message === '' ? 0 : -1" @click="supprimerImage(indexImage)" @keydown.enter="supprimerImage(indexImage)">{{ $t('supprimer') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import axios from 'axios'
import methodes from '#root/components/js/methodes-creer'
import TextareaAutosize from '#root/components/textareaAutosize.vue'
import { VueDraggableNext } from 'vue-draggable-next'

export default {
	name: 'RemueMeningesCreer',
	components: {
		TextareaAutosize,
		draggable: VueDraggableNext
	},
	extends: methodes,
	props: {
		hote: String,
		code: String,
		donnees: Object,
		statut: String,
		enregistrement: String
	},
	data () {
		return {
			question: '',
			support: {},
			options: {
				nom: 'facultatif',
				messagesLimites: false,
				messages: 10
			},
			categories: [{ texte: '', image: '', alt: '' }, { texte: '', image: '', alt: '' }],
			chargement: '',
			modale: '',
			lien: '',
			media: {},
			medias: [],
			image: '',
			alt: '',
			indexImage: -1,
			corbeille: [],
			progression: 0,
			limite: parseFloat(import.meta.env.VITE_UPLOAD_LIMIT) || 5,
			elementPrecedent: null
		}
	},
	watch: {
		enregistrement: function (valeur) {
			if (valeur === 'enregistrement' || valeur === 'lancement') {
				this.categories.forEach(function (categorie) {
					if (categorie.image !== '' && this.medias.includes(categorie.image)) {
						const index = this.medias.indexOf(categorie.image)
						this.medias.splice(index, 1)
					}
				}.bind(this))
				if (Object.keys(this.support).length > 0 && this.medias.includes(this.support.fichier)) {
					const index = this.medias.indexOf(this.support.fichier)
					this.medias.splice(index, 1)
				}
				this.corbeille.push(...this.medias)
				this.$emit('enregistrement', { question: this.question, support: this.support, options: this.options, categories: this.categories })
			} else if (valeur === 'termine') {
				this.viderCorbeille()
			}
		}
	},
	created () {
		if (Object.keys(this.donnees).length > 0) {
			this.question = this.donnees.question
			if (this.donnees.support.hasOwnProperty('image')) {
				this.support = { fichier: this.donnees.support.image, alt: this.donnees.support.alt, type: 'image' }
			} else {
				this.support = this.donnees.support
			}
			if (this.donnees.hasOwnProperty('options')) {
				this.options = this.donnees.options
				if (!this.options.hasOwnProperty('messagesLimites')) {
					this.options.messagesLimites = false
				}
				if (!this.options.hasOwnProperty('messages')) {
					this.options.messages = 10
				}
			}
			this.categories = this.donnees.categories
		}
	},
	mounted () {
		this.$nextTick(function () {
			if (this.question === '') {
				document.querySelector('#question textarea').focus()
			}
		}.bind(this))

		document.addEventListener('keydown', this.gererClavier, false)

		window.addEventListener('beforeunload', this.quitterPage, false)
	},
	beforeUnmount () {
		document.removeEventListener('keydown', this.gererClavier, false)
	},
	methods: {
		modifierParametres (type, valeur) {
			this.options[type] = valeur
		},
		ajouterCategorie () {
			if (this.categories.length < 8) {
				this.categories.push({ texte: '', image: '', alt: '' })
				const index = this.categories.length - 1
				setTimeout(function () {
					document.querySelector('#categorie' + index + ' textarea').focus()
				}, 10)
			}
		},
		supprimerCategorie (index) {
			if (this.categories.length > 1) {
				if (this.categories[index].image !== '') {
					this.corbeille.push(this.categories[index].image)
				}
				this.categories.splice(index, 1)
			}
		},
		televerserImage (index) {
			this.modale = ''
			const champ = document.querySelector('#televerser-image' + index)
			const formats = ['jpg', 'jpeg', 'png', 'gif']
			const extension = champ.files[0].name.substr(champ.files[0].name.lastIndexOf('.') + 1).toLowerCase()
			if (champ.files && champ.files[0] && formats.includes(extension) && champ.files[0].size < (this.limite * 1024 * 1000)) {
				this.chargement = 'image' + index
				const fichier = champ.files[0]
				const formulaire = new FormData()
				formulaire.append('code', this.code)
				formulaire.append('fichier', fichier)
				formulaire.append('nomfichier', fichier.name)
				axios.post(this.hote + '/api/televerser-image', formulaire, {
					headers: {
						'Content-Type': 'multipart/form-data'
					},
					onUploadProgress: function (progression) {
						const pourcentage = parseInt(Math.round((progression.loaded * 100) / progression.total))
						this.progression = pourcentage
					}.bind(this)
				}).then(function (reponse) {
					this.chargement = ''
					const donnees = reponse.data
					if (donnees === 'erreur') {
						this.$parent.message = this.$t('erreurCommunicationServeur')
					} else if (donnees === 'non_autorise') {
						this.$parent.message = this.$t('pasAutoriseModifierRemueMeninges')
					} else {
						this.categories[index].image = donnees.image
						this.categories[index].alt = donnees.alt
						this.medias.push(donnees.image)
					}
					champ.value = ''
					this.progression = 0
				}.bind(this)).catch(function () {
					champ.value = ''
					this.chargement = ''
					this.progression = 0
					this.$parent.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			} else if (!formats.includes(extension)) {
				champ.value = ''
				this.$parent.message = this.$t('formatImageNonAccepte')
			} else if (champ.files[0].size >= (this.limite * 1024 * 1000)) {
				champ.value = ''
				this.$parent.message = this.$t('tailleMaximaleFichier', { taille: this.limite })
			}
		},
		afficherImage (image, alt, index) {
			this.image = image
			this.alt = alt
			this.indexImage = index
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'image'
			this.$nextTick(function () {
				document.querySelector('#modale-image .fermer').focus()
			})
		},
		supprimerImage (index) {
			this.categories[index].image = ''
			this.categories[index].alt = ''
			this.fermerModaleImage()
		},
		fermerModaleImage () {
			this.modale = ''
			if (this.alt !== '' && this.indexImage !== -1) {
				this.categories[this.indexImage].alt = this.alt
			}
			this.image = ''
			this.alt = ''
			this.indexImage = -1
			this.gererFocus()
		},
		viderCorbeille () {
			axios.post(this.hote + '/api/supprimer-fichiers', {
				code: this.code,
				fichiers: this.corbeille
			}).then(function () {
				this.corbeille = []
				this.medias = []
			}.bind(this))
		},
		quitterPage () {
			if (this.medias.length > 0) {
				axios.post(this.hote + '/api/supprimer-fichiers', {
					code: this.code,
					fichiers: this.medias
				})
			}
		}
	}
}
</script>

<style scoped src="#root/components/css/style-creer.css"></style>

<style scoped>
.categorie .conteneur-textarea.image textarea{
	border-top-right-radius: 0!important;
	border-bottom-right-radius: 0!important;
}

#categories p {
	margin-bottom: 15px;
}

.categorie {
	position: relative;
	display: flex;
	justify-content: center;
	align-items: center;
	margin-bottom: 15px;
	z-index: 1;
}

.categorie.sortable-chosen.sortable-ghost {
	opacity: 0!important;
}

.categorie.sortable-chosen.sortable-drag {
	z-index: 2!important;
}

.categorie .poignee {
	text-align: center;
	font-size: 24px;
	width: 24px;
	cursor: move;
}

.categorie .conteneur-textarea {
	width: calc(100% - 84px);
}

.categorie .actions {
	display: flex;
	justify-content: space-evenly;
	align-items: center;
	font-size: 24px;
	width: 60px;
}

.categorie .actions label,
.categorie .actions span {
	cursor: pointer;
}

.categorie .actions .image {
	position: absolute;
	width: 30px;
    right: 30px;
	background-size: cover;
	background-position: center;
	background-repeat: no-repeat;
	border-top-right-radius: 4px;
	border-bottom-right-radius: 4px;
	height: 100%;
	cursor: pointer;
}

.categorie .actions .image + span {
	margin-left: 30px;
}

.categorie .poignee.desactive,
.categorie .actions span.desactive {
	color: #aaa;
	cursor: default;
}

#ajouter {
	display: block;
	text-align: center;
	width: 60px;
    font-size: 36px;
	cursor: pointer;
	line-height: 1;
    color: #00ced1;
    margin: 0 auto;
	cursor: pointer;
}

#modale-image label {
    display: inline-block;
    width: auto;
    margin-bottom: 0;
}

#modale-image img {
    max-height: calc(90vh - 235px);
}
</style>
