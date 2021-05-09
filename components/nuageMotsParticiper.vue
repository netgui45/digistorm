<template>
	<div id="nuage-de-mots">
		<div id="question">
			<div class="question-et-support" v-if="question !== '' && Object.keys(support).length > 0">
				<span class="question">{{ question }}</span>
				<span class="support" @click="afficherImage($event, '/fichiers/' + code + '/' + support.image)" :title="$t('afficherImage')"><img :src="'/fichiers/' + code + '/' + support.image" :alt="support.alt"></span>
			</div>
			<div class="question" v-else-if="question !== ''">
				{{ question }}
			</div>
			<div class="support" v-else-if="Object.keys(support).length > 0">
				<img :src="'/fichiers/' + code + '/' + support.image" :alt="support.alt" @click="afficherImage($event, '/fichiers/' + code + '/' + support.image)" :title="$t('afficherImage')">
			</div>
		</div>

		<div id="mot">
			<div class="conteneur-textarea">
				<textarea-autosize v-model="texte" :rows="2" :min-height="46" :max-height="124" :placeholder="$t('votreMot')" />
			</div>
			<div class="actions">
				<span class="bouton" role="button" tabindex="0" @click="envoyerReponse">{{ $t('envoyer') }}</span>
			</div>
		</div>

		<div id="mots" v-if="mots.length > 0">
			<h3 v-if="mots.length === 1">{{ $t('motEnvoye') }}</h3>
			<h3 v-else>{{ $t('motsEnvoyes') }}</h3>
			<ul>
				<li v-for="(mot, indexMot) in mots" :key="'mot_' + indexMot">
					<span v-if="mot.visible">{{ mot.texte }}</span>
					<span v-else><del>{{ mot.texte }}</del></span>
				</li>
			</ul>
		</div>

		<div class="conteneur-modale" v-if="modale === 'image'">
			<div id="modale-image" class="modale">
				<div class="conteneur">
					<div class="contenu">
						<img :src="image" :alt="$t('image')">
						<div class="actions">
							<span class="bouton" role="button" tabindex="0" @click="fermerModaleImage">{{ $t('fermer') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
export default {
	name: 'NuageMotsParticiper',
	props: {
		code: String,
		donnees: Object,
		reponses: Array,
		statut: String,
		session: Number
	},
	sockets: {
		reponseenvoyee: function () {
			this.texte = ''
		}
	},
	data () {
		return {
			question: '',
			support: {},
			texte: '',
			modale: '',
			image: ''
		}
	},
	computed: {
		hote () {
			return this.$store.state.hote
		},
		identifiant () {
			return this.$store.state.identifiant
		},
		nom () {
			return this.$store.state.nom
		},
		mots () {
			const mots = []
			this.reponses.forEach(function (item) {
				if (item.identifiant === this.identifiant) {
					mots.push({ texte: item.reponse.texte, visible: item.reponse.visible })
				}
			}.bind(this))
			return mots
		}
	},
	created () {
		this.question = this.donnees.question
		this.support = this.donnees.support
	},
	methods: {
		envoyerReponse () {
			if (this.texte.trim() !== '') {
				const id = Date.now().toString(36) + Math.random().toString(36).substr(2)
				this.$emit('validation', { reponse: { id: id, texte: this.texte.trim(), visible: true }, identifiant: this.identifiant, nom: this.nom })
				this.texte = ''
			}
		},
		afficherImage (event, image) {
			event.preventDefault()
			event.stopPropagation()
			this.image = image
			this.modale = 'image'
		},
		fermerModaleImage () {
			this.modale = ''
			this.image = ''
		}
	}
}
</script>

<style scoped>
#nuage-de-mots {
	width: 100%;
	max-width: 1024px;
	padding: 0 20px;
	margin: 40px auto 20px;
}

#question {
	margin: 0 0 40px;
}

#question .question {
	position: relative;
	display: flex;
	justify-content: center;
	align-items: center;
	font-size: 2.7rem;
	font-weight: 700;
	line-height: 1.25;
}

#question .question-et-support {
	display: flex;
	justify-content: space-between;
	align-items: center;
}

#question .question-et-support .question {
	width: calc(100% - (10rem + 20px));
}

#question .question-et-support .support {
	display: flex;
	justify-content: center;
	align-items: center;
	font-size: 0;
	width: 10rem;
	height: 10rem;
	margin-left: 20px;
	cursor: zoom-in;
}

#question .question-et-support .support img {
	max-width: 10rem;
	max-height: 10rem;
	border-radius: 5px;
}

#question .support {
	text-align: center;
}

#question .support img {
	max-width: 100%;
	max-height: 20rem;
	border-radius: 5px;
	cursor: zoom-in;
}

#mot .conteneur-textarea {
    position: relative;
    min-height: 46px;
    max-height: 124px;
}

#mot .conteneur-textarea > textarea {
	display: block;
    width: 100%;
    font-weight: 400;
    font-size: 16px;
    text-align: left;
    border-radius: 4px;
    cursor: text;
    background: #fff;
    resize: none;
    max-width: 100%;
    border: 1px solid #ddd;
    padding: 10px 15px;
}

#mots > h3 {
	font-size: 16px;
    font-weight: 700;
    display: block;
    margin: 20px 0 10px;
}

#mot .actions {
	text-align: center;
	margin-top: 5px;
}

#mot .bouton {
	display: inline-block;
	font-weight: 700;
	font-size: 18px;
	text-transform: uppercase;
	height: 40px;
	line-height: 40px;
	padding: 0 50px;
	cursor: pointer;
	color: #fff;
	text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.3);
	background: #009688;
	border-radius: 2em;
	letter-spacing: 1px;
	text-indent: 1px;
	transition: background-color 0.1s ease-in;
}

#mot .bouton:hover {
	background: #00a695;
}

#mot .conteneur-textarea + .actions {
	margin-top: 20px;
}

#mots {
	margin-top: 40px;
	margin-bottom: 30px;
}

#mots ul {
	padding: 5px 0 0;
}

#mots li {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 5px 10px;
	background: #eee;
	border-radius: 4px;
	margin-bottom: 10px;
	font-size: 16px;
	font-weight: 400;
}

#modale-image img {
	max-height: calc(90vh - 100px);
}
</style>
