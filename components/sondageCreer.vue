<template>
	<div id="sondage">
		<div id="question" class="section">
			<h2>{{ $t('question') }}</h2>
			<div class="question">
				<div class="conteneur-textarea" :class="{'image': Object.keys(support).length > 0}">
					<textarea-autosize v-model="question" :rows="1" :min-height="46" :max-height="94" :placeholder="$t('question')" />
				</div>
				<span class="actions" v-if="chargement === 'support'">
					<span class="conteneur-chargement">
						<span class="chargement" />
						<span class="progression">{{ progression }} %</span>
					</span>
				</span>
				<span class="actions" v-else-if="chargement !== 'support' && Object.keys(support).length === 0">
					<label for="televerser-support" role="button" :title="$t('ajouterImage')"><i class="material-icons">add_photo_alternate</i></label>
					<input id="televerser-support" type="file" @change="televerserImage('support')" style="display: none" accept=".jpg, .jpeg, .png, .gif">
				</span>
				<span class="actions image" v-else-if="chargement !== 'support' && Object.keys(support).length > 0" @click="afficherSupport('/fichiers/' + code + '/' + support.image)" :title="$t('afficherImage')" :style="{'background-image': 'url(/fichiers/' + code + '/' + support.image + ')'}" />
			</div>
		</div>

		<div id="items" class="section">
			<h2>{{ $t('reponses') }}</h2>
			<div class="options">
				<label class="bouton-radio">{{ $t('choixUnique') }}
					<input type="radio" name="option" :checked="option === 'choix-unique'" @change="modifierOption('choix-unique')">
					<span class="coche" />
				</label>
				<label class="bouton-radio">{{ $t('choixMultiples') }}
					<input type="radio" name="option" :checked="option === 'choix-multiples'" @change="modifierOption('choix-multiples')">
					<span class="coche" />
				</label>
			</div>
			<draggable class="items" v-model="items" draggable=".item" handle=".poignee" filter=".desactive" :animation="150" :scroll="true" :force-fallback="true">
				<div :id="'item' + index" class="item" v-for="(item, index) in items" :key="'item_' + index">
					<span class="poignee" :class="{'desactive': chargement.substring(0, 5) === 'image' || items.length === 1}">
						<i class="material-icons">drag_indicator</i>
					</span>
					<div class="conteneur-textarea" :class="{'image': item.image !== ''}">
						<textarea-autosize v-model="items[index].texte" :rows="1" :min-height="46" :max-height="94" :placeholder="'Choix ' + (index + 1)" />
					</div>
					<span class="actions" v-if="chargement === 'image' + index">
						<span class="conteneur-chargement">
							<span class="chargement" />
							<span class="progression">{{ progression }} %</span>
						</span>
						<span @click="supprimerItem(index)" :class="{'desactive': items.length === 1}" :title="$t('supprimerReponse')"><i class="material-icons">delete</i></span>
					</span>
					<span class="actions" v-else-if="chargement !== 'image' + index && item.image === ''">
						<label :for="'televerser-image' + index" :title="$t('ajouterImage')" role="button"><i class="material-icons">add_photo_alternate</i></label>
						<input :id="'televerser-image' + index" type="file" @change="televerserImage(index)" style="display: none" accept=".jpg, .jpeg, .png, .gif">
						<span @click="supprimerItem(index)" :class="{'desactive': items.length === 1}" :title="$t('supprimerReponse')"><i class="material-icons">delete</i></span>
					</span>
					<span class="actions" v-else-if="chargement !== 'image' + index && item.image !== ''">
						<span class="image" @click="afficherImage('/fichiers/' + code + '/' + item.image, index)" :title="$t('afficherImage')" :style="{'background-image': 'url(/fichiers/' + code + '/' + item.image + ')'}" />
						<span @click="supprimerItem(index)" :class="{'desactive': items.length === 1}" :title="$t('supprimerReponse')"><i class="material-icons">delete</i></span>
					</span>
				</div>
			</draggable>

			<span id="ajouter" role="button" :title="$t('ajouterReponse')" @click="ajouterItem" v-if="items.length < 26"><i class="material-icons">add_circle_outline</i></span>
		</div>

		<div class="conteneur-modale" v-if="modale === 'support'">
			<div id="modale-image" class="modale">
				<header>
					<span class="titre" />
					<span class="fermer" role="button" @click="fermerModaleImage"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<img :src="image" :alt="$t('image')">
						<div class="actions">
							<label for="televerser-support" class="bouton" role="button" tabindex="0">{{ $t('modifier') }}</label>
							<input id="televerser-support" type="file" @change="televerserImage('support')" style="display: none" accept=".jpg, .jpeg, .png, .gif">
							<span class="bouton" role="button" tabindex="0" @click="supprimerImage('support')">{{ $t('supprimer') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="conteneur-modale" v-else-if="modale === 'image'">
			<div id="modale-image" class="modale">
				<header>
					<span class="titre" />
					<span class="fermer" role="button" @click="fermerModaleImage"><i class="material-icons">close</i></span>
				</header>
				<div class="conteneur">
					<div class="contenu">
						<img :src="image" :alt="$t('image')">
						<div class="actions">
							<label :for="'televerser-image' + indexImage" class="bouton" role="button" tabindex="0">{{ $t('modifier') }}</label>
							<input :id="'televerser-image' + indexImage" type="file" @change="televerserImage(indexImage)" style="display: none" accept=".jpg, .jpeg, .png, .gif">
							<span class="bouton" role="button" tabindex="0" @click="supprimerImage(indexImage)">{{ $t('supprimer') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import axios from 'axios'
import draggable from 'vuedraggable'

export default {
	name: 'SondageCreer',
	components: {
		draggable
	},
	props: {
		code: String,
		donnees: Object,
		statut: String,
		enregistrement: String
	},
	data () {
		return {
			question: '',
			support: {},
			option: 'choix-unique',
			items: [{ texte: '', image: '', alt: '' }, { texte: '', image: '', alt: '' }],
			chargement: '',
			modale: '',
			image: '',
			indexImage: -1,
			images: [],
			corbeille: [],
			progression: 0
		}
	},
	computed: {
		hote () {
			return this.$store.state.hote
		}
	},
	watch: {
		enregistrement: function (valeur) {
			if (valeur === 'enregistrement' || valeur === 'lancement') {
				this.items.forEach(function (item) {
					if (item.image !== '' && this.images.includes(item.image)) {
						const index = this.images.indexOf(item.image)
						this.images.splice(index, 1)
					}
				}.bind(this))
				if (Object.keys(this.support).length > 0 && this.images.includes(this.support.image)) {
					const index = this.images.indexOf(this.support.image)
					this.images.splice(index, 1)
				}
				this.corbeille.push(...this.images)
				this.$emit('enregistrement', { question: this.question, support: this.support, option: this.option, items: this.items })
			} else if (valeur === 'termine') {
				this.viderCorbeille()
			}
		}
	},
	created () {
		if (Object.keys(this.donnees).length > 0) {
			this.question = this.donnees.question
			this.support = this.donnees.support
			this.option = this.donnees.option
			this.items = this.donnees.items
		}
	},
	mounted () {
		this.$nextTick(function () {
			if (this.question === '') {
				document.querySelector('#question textarea').focus()
			}
		}.bind(this))
		window.addEventListener('beforeunload', this.quitterPage, false)
	},
	beforeDestroy () {
		window.removeEventListener('beforeunload', this.quitterPage, false)
	},
	methods: {
		modifierOption (option) {
			this.option = option
		},
		ajouterItem () {
			if (this.items.length < 26) {
				this.items.push({ texte: '', image: '', alt: '' })
				const index = this.items.length - 1
				this.$nextTick(function () {
					document.querySelector('#item' + index + ' textarea').focus()
				})
			}
		},
		supprimerItem (index) {
			if (this.items.length > 1) {
				if (this.items[index].image !== '') {
					this.corbeille.push(this.items[index].image)
				}
				this.items.splice(index, 1)
			}
		},
		televerserImage (type) {
			this.modale = ''
			let champ = ''
			if (type === 'support') {
				champ = document.querySelector('#televerser-support')
			} else {
				champ = document.querySelector('#televerser-image' + type)
			}
			const formats = ['jpg', 'jpeg', 'png', 'gif']
			const extension = champ.files[0].name.substr(champ.files[0].name.lastIndexOf('.') + 1).toLowerCase()
			if (champ.files && champ.files[0] && formats.includes(extension) && champ.files[0].size < 5242880) {
				if (type === 'support') {
					this.chargement = 'support'
				} else {
					this.chargement = 'image' + type
				}
				const fichier = champ.files[0]
				const formulaire = new FormData()
				formulaire.append('code', this.code)
				formulaire.append('fichier', fichier)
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
						this.$store.dispatch('modifierMessage', this.$t('erreurCommunicationServeur'))
					} else if (donnees === 'non_autorise') {
						this.$store.dispatch('modifierMessage', this.$t('pasAutoriseModifierSondage'))
					} else {
						if (type === 'support') {
							this.support = donnees
						} else {
							this.items[type].image = donnees.image
							this.items[type].alt = donnees.alt
						}
						this.images.push(donnees.image)
					}
					champ.value = ''
					this.progression = 0
				}.bind(this)).catch(function () {
					champ.value = ''
					this.chargement = ''
					this.progression = 0
					this.$store.dispatch('modifierMessage', this.$t('erreurCommunicationServeur'))
				}.bind(this))
			} else {
				if (!formats.includes(extension)) {
					this.$store.dispatch('modifierMessage', this.$t('formatImageNonAccepte'))
				} else if (champ.files[0].size >= 5242880) {
					this.$store.dispatch('modifierMessage', this.$t('tailleMaximaleImage'))
				}
				champ.value = ''
			}
		},
		afficherSupport (image) {
			this.image = image
			this.modale = 'support'
		},
		afficherImage (image, index) {
			this.image = image
			this.indexImage = index
			this.modale = 'image'
		},
		supprimerImage (type) {
			if (type === 'support') {
				this.support = {}
			} else {
				this.items[type].image = ''
				this.items[type].alt = ''
			}
			this.fermerModaleImage()
		},
		fermerModaleImage () {
			this.modale = ''
			this.image = ''
			this.indexImage = -1
		},
		viderCorbeille () {
			axios.post(this.hote + '/api/supprimer-fichiers', {
				code: this.code,
				fichiers: this.corbeille
			}).then(function () {
				this.corbeille = []
				this.images = []
			}.bind(this))
		},
		quitterPage () {
			axios.post(this.hote + '/api/supprimer-fichiers', {
				code: this.code,
				fichiers: this.images
			})
		}
	}
}
</script>

<style scoped>
.question {
	position: relative;
	display: flex;
	justify-content: flex-start;
	align-items: center;
}

.question .conteneur-textarea {
	width: calc(100% - 30px);
}

.item .conteneur-textarea.image textarea,
.question .conteneur-textarea.image textarea {
	border-top-right-radius: 0!important;
	border-bottom-right-radius: 0!important;
}

.question .actions {
	text-align: center;
	font-size: 24px;
	width: 30px;
}

.question .actions.image {
	position: absolute;
    right: 0;
	background-size: cover;
	background-position: center;
	background-repeat: no-repeat;
	border-top-right-radius: 4px;
	border-bottom-right-radius: 4px;
	height: 100%;
	cursor: pointer;
}

.item {
	position: relative;
	display: flex;
	justify-content: center;
	align-items: center;
	margin-bottom: 15px;
	z-index: 1;
}

.item.sortable-chosen.sortable-ghost {
	opacity: 0!important;
}

.item.sortable-chosen.sortable-drag {
	z-index: 2!important;
}

.item .poignee {
	text-align: center;
	font-size: 24px;
	width: 24px;
	cursor: move;
}

.item .conteneur-textarea {
	width: calc(100% - 84px);
}

.item .actions {
	display: flex;
	justify-content: space-evenly;
	align-items: center;
	font-size: 24px;
	width: 60px;
}

.question .actions label,
.item .actions label,
.item .actions span {
	cursor: pointer;
}

.item .actions .image {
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

.item .actions .image + span {
	margin-left: 28px;
}

.item .poignee.desactive,
.item .actions span.desactive {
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

#modale-image img {
	max-height: calc(90vh - 145px);
}

#modale-image label {
	display: inline-block;
	width: auto;
	margin-bottom: 0;
}
</style>
