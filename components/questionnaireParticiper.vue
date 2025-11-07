<template>
	<div id="questionnaire">
		<div id="progression" :class="{'rebours': options.hasOwnProperty('tempsReponse') && options.tempsReponse === true, 'desactive': reponseEnvoyee[indexQuestion] === 'reponse-envoyee'}" v-if="indexQuestion > -1 && questions.length > 1">
			{{ $t('question') }} {{ indexQuestion + 1 }} / {{ questions.length }}
			<Rebours :date="date" :secondes="parseInt(questions[indexQuestion].temps)" :indexQuestion="indexQuestion" @tempsEcoule="definirTempsEcoule" v-if="options.hasOwnProperty('tempsReponse') && options.tempsReponse === true && indexQuestion > -1 && date > 0" />
		</div>
		<div id="progression" v-else-if="indexQuestion === -1 && description !=='' && Object.keys(support).length === 0">
			{{ $t('description') }}
		</div>
		<div id="progression" v-else-if="indexQuestion === -1 && description !=='' && Object.keys(support).length > 0">
			{{ $t('descriptionEtSupport') }}
		</div>

		<div id="support" v-if="indexQuestion > -1 && Object.keys(support).length > 0">
			<span class="bouton" role="button" :tabindex="definirTabIndex()" @click="afficherSupport" @keydown.enter="afficherSupport">{{ $t('afficherSupport') }}</span>
		</div>

		<div id="description" v-if="description !== '' || Object.keys(support).length > 0" v-show="indexQuestion === -1">
			<div class="description" v-if="description !== ''" v-html="verifierLien(description)" />
			<div class="support" v-if="Object.keys(support).length > 0">
				<img role="button" :tabindex="definirTabIndex()" v-if="support.type === 'image'" :src="'/fichiers/' + code + '/' + support.fichier" :alt="support.alt" @click="afficherImage($event, '/fichiers/' + code + '/' + support.fichier, support.alt)" @keydown.enter="afficherImage($event, '/fichiers/' + code + '/' + support.fichier, support.alt)">
				<audio v-else-if="support.type === 'audio'" controls :src="'/fichiers/' + code + '/' + support.fichier" />
				<div class="video" v-else-if="support.type === 'video'">
					<iframe :src="support.lien" allow="autoplay; fullscreen" />
				</div>
			</div>
		</div>

		<div id="questions" :class="{'avec-progression': indexQuestion > -1 && questions.length > 1}">
			<TransitionGroup name="fondu">
				<div class="q" v-for="(q, indexQ) in questions" v-show="indexQuestion === indexQ" :key="'q_' + indexQ">
					<div :id="'question' + indexQ">
						<div class="question-et-image" v-if="q.question !== '' && Object.keys(q.support).length > 0 && q.support.image && q.support.image !== ''">
							<span class="question" v-html="verifierLien(q.question)" />
							<span class="support" role="button" :tabindex="definirTabIndex()" @click="afficherImage($event, '/fichiers/' + code + '/' + q.support.image, q.support.alt)" @keydown.enter="afficherImage($event, '/fichiers/' + code + '/' + q.support.image, q.support.alt)" :title="$t('afficherImage')"><img :src="'/fichiers/' + code + '/' + q.support.image" :alt="q.support.alt"></span>
						</div>
						<div class="question-et-audio" v-else-if="q.question !== '' && Object.keys(q.support).length > 0 && q.support.audio && q.support.audio !== ''">
							<div class="question" v-html="verifierLien(q.question)" />
							<audio controls :src="'/fichiers/' + code + '/' + q.support.audio" />
						</div>
						<div class="question" v-else-if="q.question !== ''" v-html="verifierLien(q.question)" />
						<div class="support" v-else-if="Object.keys(q.support).length > 0">
							<img role="button" :tabindex="definirTabIndex()" :src="'/fichiers/' + code + '/' + q.support.image" :alt="q.support.alt" @click="afficherImage($event, '/fichiers/' + code + '/' + q.support.image, q.support.alt)" @keydown.enter="afficherImage($event, '/fichiers/' + code + '/' + q.support.image, q.support.alt)" :title="$t('afficherImage')" v-if="q.support.image && q.support.image !== ''">
							<audio controls :src="'/fichiers/' + code + '/' + q.support.audio" v-else-if="q.support.audio && q.support.audio !== ''" />
						</div>
					</div>

					<div :id="'items' + indexQ" class="items" v-if="q.option !== 'texte-court'">
						<template v-for="(item, index) in q.items">
							<label :id="'item' + indexQ + '_' + index" class="item" :tabindex="definirTabIndex()" :class="{'desactive': reponseEnvoyee[indexQ] === 'reponse-envoyee', 'correct': (options.reponses === 'oui' || options.reponses === 'utilisateur') && donneesSession[indexQ] && verifierItemCorrect(donneesSession[indexQ].itemsCorrects, item) === true && reponseEnvoyee[indexQ] === 'reponse-envoyee', 'audio-et-texte': verifierItemAudioTexte(item) === true}" @keydown.enter="activerInput('item' + indexQ + '_' + index + ' input')" v-if="verifierItem(item) === true" :key="'item_' + indexQ + '_' + index">
								<span class="icone material-icons" v-if="q.option === 'choix-unique' && verifierReponse(reponse[indexQ], item) === false">radio_button_unchecked</span>

								<span class="icone material-icons" v-else-if="q.option === 'choix-multiples' && verifierReponse(reponse[indexQ], item) === false">check_box_outline_blank</span>

								<span class="icone material-icons" v-else-if="q.option === 'choix-unique' && verifierReponse(reponse[indexQ], item) === true">radio_button_checked</span>

								<span class="icone material-icons" v-else-if="q.option === 'choix-multiples' && verifierReponse(reponse[indexQ], item) === true">check_box</span>

								<span class="image" role="button" :tabindex="definirTabIndex()" v-if="item.image && item.image !== ''" @click="afficherImage($event, '/fichiers/' + code + '/' + item.image, item.alt)" @keydown.enter="afficherImage($event, '/fichiers/' + code + '/' + item.image, item.alt)" :title="$t('afficherImage')"><img :src="'/fichiers/' + code + '/' + item.image" :alt="item.alt"></span>

								<span class="audio" v-else-if="item.audio && item.audio !== ''"><audio controls :src="'/fichiers/' + code + '/' + item.audio" /></span>

								<span class="texte" v-if="item.texte !== ''">{{ item.texte }}</span>

								<input type="radio" name="item" :value="item.texte" @change="definirReponse($event, indexQ)" :disabled="reponseEnvoyee[indexQ] === 'reponse-envoyee'" style="display: none;" v-if="q.option === 'choix-unique' && item.texte !== ''">

								<input type="checkbox" name="item" :value="item.texte" @change="definirReponse($event, indexQ)" :disabled="reponseEnvoyee[indexQ] === 'reponse-envoyee'" style="display: none;" v-else-if="q.option === 'choix-multiples' && item.texte !== ''">

								<input type="radio" name="item" :value="item.image" @change="definirReponse($event, indexQ)" :disabled="reponseEnvoyee[indexQ] === 'reponse-envoyee'" style="display: none;" v-else-if="q.option === 'choix-unique' && item.image && item.image !== ''">

								<input type="checkbox" name="item" :value="item.image" @change="definirReponse($event, indexQ)" :disabled="reponseEnvoyee[indexQ] === 'reponse-envoyee'" style="display: none;" v-else-if="q.option === 'choix-multiples' && item.image && item.image !== ''">

								<input type="radio" name="item" :value="item.audio" @change="definirReponse($event, indexQ)" :disabled="reponseEnvoyee[indexQ] === 'reponse-envoyee'" style="display: none;" v-else-if="q.option === 'choix-unique' && item.audio && item.audio !== ''">

								<input type="checkbox" name="item" :value="item.audio" @change="definirReponse($event, indexQ)" :disabled="reponseEnvoyee[indexQ] === 'reponse-envoyee'" style="display: none;" v-else-if="q.option === 'choix-multiples' && item.audio && item.audio !== ''">
							</label>
						</template>
					</div>
					<div :id="'reponses' + indexQ" class="conteneur-textarea" :class="{'reponse-envoyee': reponseEnvoyee[indexQ] === 'reponse-envoyee', 'correct': reponseCorrecte === true}" v-else>
						<TextareaAutosize :rows="2" :min-height="46" :max-height="124" :placeholder="$t('votreReponse')" @input="definirReponse($event, indexQ)" v-if="indexQuestion === indexQ && reponseEnvoyee[indexQ] !== 'reponse-envoyee'" />
						<div class="reponse-texte-court" v-if="indexQuestion === indexQ && reponseEnvoyee[indexQ] === 'reponse-envoyee'" v-html="definirReponseEnvoyee(indexQ)" />
					</div>

					<div class="retroaction" v-if="(options.reponses === 'oui' || options.reponses === 'utilisateur') && options.retroaction === true && retroaction !== '' && reponseEnvoyee[indexQ] === 'reponse-envoyee'">
						<span v-html="verifierLien(retroaction)" />
					</div>

					<div class="actions" v-if="options.progression === 'libre'">
						<span class="bouton bouton-reponse" role="button" :tabindex="definirTabIndex()" :class="{'desactive': reponse[indexQ].length === 0}" @click="envoyerReponse(indexQ)" @keydown.enter="envoyerReponse(indexQ)" v-if="statut !== 'verrouille' && reponseEnvoyee[indexQ] !== 'reponse-envoyee'">{{ $t('envoyer') }}</span>
						<span class="bouton bouton-reponse desactive" role="button" :tabindex="definirTabIndex()" v-else-if="statut === 'verrouille' && reponseEnvoyee[indexQ] !== 'reponse-envoyee'">{{ $t('envoyer') }}</span>
						<span class="bouton" role="button" :tabindex="definirTabIndex()" @click="modifierIndexQuestion" @keydown.enter="modifierIndexQuestion" v-if="statut !== 'verrouille' && reponseEnvoyee[indexQ] === 'reponse-envoyee' && reponse[indexQ + 1] && reponse[indexQ + 1].length === 0">{{ $t('questionSuivante') }}</span>
						<span class="bouton desactive" role="button" :tabindex="definirTabIndex()" v-else-if="statut === 'verrouille' && reponseEnvoyee[indexQ] === 'reponse-envoyee' && reponse[indexQ + 1] && reponse[indexQ + 1].length === 0">{{ $t('questionSuivante') }}</span>
					</div>
				</div>
			</TransitionGroup>
		</div>
	</div>
</template>

<script>
import linkifyHtml from 'linkify-html'
import TextareaAutosize from '#root/components/textareaAutosize.vue'
import Rebours from '#root/components/rebours.vue'
import methodes from '#root/components/js/methodes-multi-participer'

export default {
	name: 'QuestionnaireParticiper',
	components: {
		TextareaAutosize,
		Rebours
	},
	extends: methodes,
	props: {
		hote: String,
		identifiant: String,
		nom: String,
		code: String,
		donnees: Object,
		reponses: Array,
		donneesSession: Array,
		statut: String,
		session: Number,
		indexQuestion: Number,
		date: Number,
		validation: String,
		reponseEnvoyee: Array
	},
	data () {
		return {
			description: '',
			support: {},
			options: {},
			questions: [],
			reponse: [],
			temps: [],
			reponseCorrecte: false,
			retroaction: ''
		}
	},
	watch: {
		validation: function (valeur) {
			if (this.options.progression === 'animateur' && valeur === 'validation' && this.options.points === 'classique' && this.reponse[this.indexQuestion].length > 0) {
				this.$emit('validation', { reponse: this.reponse, identifiant: this.identifiant, nom: this.nom })
			} else if (this.options.progression === 'animateur' && valeur === 'validation' && this.options.points !== 'classique' && this.reponse[this.indexQuestion].length > 0) {
				const temps = Math.abs((new Date().getTime() - this.date) / 1000)
				this.temps[this.indexQuestion] = temps
				this.$emit('validation', { reponse: this.reponse, temps: this.temps, identifiant: this.identifiant, nom: this.nom })
			} else {
				this.$parent.$parent.validation = ''
			}
		},
		reponseEnvoyee: {
			handler: function (reponse) {
				if (reponse[this.indexQuestion] === 'reponse-envoyee' && this.options.progression === 'libre' && this.$parent.$parent.notification === '') {
					this.$parent.$parent.notification = this.$t('reponseEnvoyee')
				}
			},
			deep: true
		},
		indexQuestion: function (indexQuestion) {
			if (indexQuestion > - 1 && this.reponseEnvoyee[indexQuestion] === 'reponse-envoyee' && this.donneesSession[indexQuestion]) {
				this.reponseCorrecte = this.donneesSession[indexQuestion].reponseCorrecte
				if (this.donneesSession[indexQuestion].retroaction !== '') {
					this.retroaction = this.donneesSession[indexQuestion].retroaction
				}
			} else {
				this.reponseCorrecte = false
				this.retroaction = ''
			}
			if (this.questions[indexQuestion] && this.questions[indexQuestion].option === 'texte-court' && this.reponseEnvoyee[indexQuestion] !== 'reponse-envoyee') {
				setTimeout(function () {
					document.querySelector('#reponses' + indexQuestion + ' textarea').focus()
				}.bind(this), 0)
			}
		},
		donneesSession: {
			handler: function (donneesSession) {
				if (this.indexQuestion > - 1 && this.reponseEnvoyee[this.indexQuestion] === 'reponse-envoyee' && donneesSession[this.indexQuestion]) {
					this.reponseCorrecte = donneesSession[this.indexQuestion].reponseCorrecte
					if (donneesSession[this.indexQuestion].retroaction !== '') {
						this.retroaction = donneesSession[this.indexQuestion].retroaction
					}
				}
			},
			deep: true
		}
	},
	created () {
		this.description = this.donnees.description
		this.support = this.donnees.support
		this.options = this.donnees.options
		if (!this.options.hasOwnProperty('points')) {
			this.options.points = 'classique'
		}
		if (this.options.reponses === true) {
			this.options.reponses = 'oui'
		} else if (this.options.reponses === false) {
			this.options.reponses = 'non'
		}
		this.questions = this.donnees.questions
		this.reponses.forEach(function (item) {
			if (item.identifiant === this.identifiant) {
				this.reponse = item.reponse
				if (item.hasOwnProperty('temps')) {
					this.temps = item.temps
				}
			}
		}.bind(this))
		if (this.reponse.length === 0) {
			this.questions.forEach(function () {
				this.reponse.push([])
				this.temps.push([])
			}.bind(this))
		}
		if (this.donneesSession[this.indexQuestion]) {
			this.reponseCorrecte = this.donneesSession[this.indexQuestion].reponseCorrecte
			if (this.donneesSession[this.indexQuestion].retroaction !== '') {
				this.retroaction = this.donneesSession[this.indexQuestion].retroaction
			}
		}
	},
	methods: {
		envoyerReponse (indexQuestion) {
			if (this.reponse[indexQuestion].length > 0 && this.reponseEnvoyee[indexQuestion] !== 'reponse-envoyee' && this.options.points === 'classique') {
				this.$emit('validation', { reponse: this.reponse, identifiant: this.identifiant, nom: this.nom })
			} else if (this.reponse[indexQuestion].length > 0 && this.reponseEnvoyee[indexQuestion] !== 'reponse-envoyee' && this.options.points !== 'classique') {
				const temps = Math.abs((new Date().getTime() - this.date) / 1000)
				this.temps[indexQuestion] = temps
				this.$emit('validation', { reponse: this.reponse, temps: this.temps, identifiant: this.identifiant, nom: this.nom })
			}
		},
		definirTempsEcoule () {
			this.$parent.$parent.tempsEcoule = true
		},
		verifierLien (item) {
			let html = ''
			if (item !== '') {
				html = linkifyHtml(item, {
					defaultProtocol: 'https',
					target: '_blank'
				})
			}
			return html
		}
	}
}
</script>

<style scoped src="#root/components/css/style-multi-participer.css"></style>

<style>
#description .description a,
#questions .question a {
	color: #00a1e3;
  	text-decoration: underline;
}

#questions .retroaction span a {
	text-decoration: underline;
}
</style>
