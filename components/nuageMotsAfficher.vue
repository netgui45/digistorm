<template>
	<div id="nuage-de-mots">
		<div id="question">
			<div class="question-et-support" v-if="question !== '' && Object.keys(support).length > 0">
				<span class="question">{{ question }}</span>
				<span class="support" @click="afficherImage($event, '/fichiers/' + code + '/' + support.image)"><img :src="'/fichiers/' + code + '/' + support.image" :alt="support.alt"></span>
			</div>
			<div class="question" v-else-if="question !== ''">
				{{ question }}
			</div>
			<div class="support" v-else-if="Object.keys(support).length > 0">
				<img :src="'/fichiers/' + code + '/' + support.image" :alt="support.alt" @click="afficherImage($event, '/fichiers/' + code + '/' + support.image)">
			</div>
		</div>

		<div id="conteneur-nuage" :style="{'top': hauteurQuestion + 'px', 'height': hauteurConteneur + 'px'}">
			<vue-word-cloud :animation-duration="300" animation-easing="ease-in-out" :animation-overlap="1" color="#00ced1" font-family="HKGrotesk-ExtraBold" :spacing="1/2" :words="mots">
				<template slot-scope="{text, weight, word}">
					<div :title="text + ' (' + weight + ')'" style="cursor: pointer;" @click="afficherMot(word)">
						{{ text }}
					</div>
				</template>
			</vue-word-cloud>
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

		<div class="conteneur-modale" v-if="modale === 'mot'">
			<div id="modale-mot" class="modale">
				<div class="conteneur">
					<div class="contenu">
						<p>{{ mot.text }}</p>
						<div class="actions">
							<span class="bouton" role="button" tabindex="0" @click="supprimerMot">{{ $t('supprimer') }}</span>
							<span class="bouton" role="button" tabindex="0" @click="fermerModaleMot">{{ $t('fermer') }}</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import fitty from 'fitty'

export default {
	name: 'NuageMotsAfficher',
	props: {
		code: String,
		donnees: Object,
		reponses: Array,
		statut: String,
		session: Number
	},
	data () {
		return {
			question: '',
			support: {},
			modale: '',
			image: '',
			mots: [],
			mot: '',
			couleurs: ['#ffd077', '#3bc4c7', '#3a9eea', '#ff4e69', '#461e47'],
			hauteurQuestion: 0,
			hauteurConteneur: 0
		}
	},
	computed: {
		hote () {
			return this.$store.state.hote
		}
	},
	watch: {
		reponses: function () {
			this.definirMots()
		}
	},
	created () {
		this.question = this.donnees.question
		this.support = this.donnees.support
		this.definirMots()
	},
	mounted () {
		this.verifierConteneur()
		window.addEventListener('resize', this.verifierConteneur, false)
	},
	beforeDestroy () {
		window.removeEventListener('resize', this.verifierConteneur, false)
	},
	methods: {
		definirMots () {
			// const copieMots = JSON.parse(JSON.stringify(this.mots))
			const mots = []
			this.reponses.forEach(function (item) {
				if (item.reponse.visible) {
					if (mots.map(mot => mot.text).includes(item.reponse.texte) === true) {
						mots.forEach(function (mot, indexMot) {
							if (mot.text === item.reponse.texte) {
								mots[indexMot].weight = mot.weight + 1
							}
						})
					} else {
						const id = Math.random().toString(16).slice(3)
						const couleur = this.couleurs[Math.floor(Math.random() * this.couleurs.length)]
						mots.push({ id: id, text: item.reponse.texte, weight: 1, number: 1, rotation: 0, fontFamily: 'HKGrotesk-ExtraBold', color: couleur })
					}
				}
			}.bind(this))
			this.mots = mots
		},
		afficherMot (mot) {
			let taille = 40
			if (window.innerWidth < 400) {
				taille = 25
			} else if (window.innerWidth > 399 && window.innerWidth < 599) {
				taille = 32
			}
			this.mot = mot
			this.modale = 'mot'
			this.$nextTick(function () {
				fitty('#modale-mot p', {
					minSize: taille,
					maxSize: 200,
					multiLine: true
				})
			})
		},
		supprimerMot () {
			const id = this.mot.id
			this.mots.forEach(function (mot, index) {
				if (mot.id === id) {
					this.mots.splice(index, 1)
				}
			}.bind(this))
			this.$socket.emit('supprimermot', { code: this.code, session: this.session, mot: this.mot.text })
			this.fermerModaleMot()
		},
		fermerModaleMot () {
			this.modale = ''
			this.mot = ''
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
		},
		verifierConteneur () {
			const hauteurConteneur = document.querySelector('#conteneur').offsetHeight - (document.querySelector('#question').offsetHeight + 80)
			const hauteurQuestion = document.querySelector('#question').offsetHeight + 80
			this.hauteurConteneur = hauteurConteneur
			this.hauteurQuestion = hauteurQuestion
		}
	}
}
</script>

<style scoped>
#question {
	position: fixed;
	top: 40px;
	left: 0;
	right: 0;
	width: 100%;
	max-width: 1024px;
	padding: 0 20px;
	margin: 40px auto;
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
	max-height: 12rem;
	border-radius: 5px;
	cursor: zoom-in;
}

#conteneur-nuage {
	position: absolute;
	left: 0;
	right: 0;
	width: 100%;
}

#modale-image img {
	max-height: calc(90vh - 100px);
}

#modale-mot  {
	text-align: center;
	max-width: 984px;
}

#modale-mot .conteneur {
	padding: 30px 25px;
}

#modale-mot p {
    font-weight: 400;
}
</style>
