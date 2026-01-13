import axios from 'axios'

export default {
	data () {
		return {
			limite: parseFloat(import.meta.env.VITE_UPLOAD_LIMIT) || 5,
			stockage: import.meta.env.VITE_STORAGE,
			lienPublicS3: import.meta.env.VITE_S3_PUBLIC_LINK
		}
	},
	watch: {
		accordeonOuvert: function (index) {
			const accordeons = document.querySelectorAll('.contenu-accordeon')
			accordeons.forEach(function (accordeon) {
				accordeon.style.display = 'none'
			})
			if (index !== -1) {
				const accordeon = document.querySelector('#accordeon' + index + ' .contenu-accordeon')
				accordeon.style.display = 'block'
			}
		},
		enregistrement: function (valeur) {
			if (valeur === 'enregistrement' || valeur === 'lancement') {
				if (Object.keys(this.support).length > 0 && this.medias.includes(this.support.fichier)) {
					const index = this.medias.indexOf(this.support.fichier)
					this.medias.splice(index, 1)
				}
				this.questions.forEach(function (q) {
					if (q.hasOwnProperty('items')) {
						q.items.forEach(function (item) {
							let index
							if (item.hasOwnProperty('image') && item.image !== '' && this.medias.includes(item.image)) {
								index = this.medias.indexOf(item.image)
								this.medias.splice(index, 1)
							}
							if (item.hasOwnProperty('audio') && item.audio !== '' && this.medias.includes(item.audio)) {
								index = this.medias.indexOf(item.audio)
								this.medias.splice(index, 1)
							}
						}.bind(this))
					}
					if (Object.keys(q.support).length > 0 && q.support.hasOwnProperty('image') && this.medias.includes(q.support.image)) {
						const index = this.medias.indexOf(q.support.image)
						this.medias.splice(index, 1)
					}
					if (Object.keys(q.support).length > 0 && q.support.hasOwnProperty('audio') && this.medias.includes(q.support.audio)) {
						const index = this.medias.indexOf(q.support.audio)
						this.medias.splice(index, 1)
					}
				}.bind(this))
				this.corbeille.push(...this.medias)
				let indexQuestion = 0
				if (this.description !== '' || Object.keys(this.support).length > 0) {
					indexQuestion = -1
				}
				this.$emit('enregistrement', { description: this.description, support: this.support, options: this.options, questions: this.questions, indexQuestion: indexQuestion, copieIndexQuestion: indexQuestion })
			} else if (valeur === 'termine') {
				this.viderCorbeille()
			}
		}
	},
	methods: {
		activerInput (id) {
			document.querySelector('#' + id).click()
		},
		definirTabIndex () {
			return this.$parent.modale === '' && this.$parent.message === '' && this.$parent.modaleConfirmation === '' && this.modale === '' ? 0 : -1
		},
		definirCheminFichier (fichier) {
			if (this.stockage === 's3' && this.lienPublicS3 && this.lienPublicS3 !== '') {
				return this.lienPublicS3 + '/' + this.code + '/' + fichier
			} else {
				return '/fichiers/' + this.code + '/' + fichier
			}
		},
		definirTitre (indexQuestion) {
			if (this.accordeonOuvert !== indexQuestion && this.questions[indexQuestion].question !== '') {
				return this.$t('question') + ' ' + (indexQuestion + 1) + this.$t('doublePoint') + this.questions[indexQuestion].question
			} else {
				return this.$t('question') + ' ' + (indexQuestion + 1)
			}
		},
		gererAccordeon (indexQuestion) {
			if (this.accordeonOuvert === indexQuestion) {
				this.accordeonOuvert = -1
			} else {
				this.accordeonOuvert = indexQuestion
			}
			if (this.questions[indexQuestion].question === '') {
				setTimeout(function () {
					if (document.querySelector('#question' + indexQuestion + ' .question textarea')) {
						document.querySelector('#question' + indexQuestion + ' .question textarea').focus()
					}
				}, 10)
			}
		},
		definirMediaItem (item) {
			let media = false
			if (item.hasOwnProperty('image') && item.image !== '') {
				media = true
			} else if (item.hasOwnProperty('audio') && item.audio !== '') {
				media = true
			}
			return media
		},
		afficherAjouterMedia () {
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'ajouter-media'
			this.$emit('modale', true)
			this.$nextTick(function () {
				document.querySelector('#modale-ajouter-media input').focus()
			})
		},
		fermerModaleAjouterMedia () {
			this.modale = ''
			this.lien = ''
			this.$emit('modale', false)
			this.gererFocus()
		},
		ajouterVideo () {
			let id
			let lien
			// eslint-disable-next-line
			const regExpIframe = RegExp('<iframe(.+)</iframe>', 'g')
			// eslint-disable-next-line
			const regExpYT = /http(?:s?):\/\/(?:www\.)?youtu(?:be\.com\/watch\?v=|\.be\/)([\w\-\_]*)(&(amp;)?[\w\?=]*)?/
			if (this.lien.includes('ladigitale.dev/digiview/inc/video.php') && regExpIframe.test(this.lien) === true) {
				lien = this.lien.match(/<iframe [^>]*src="[^"]*"[^>]*>/g).map(x => x.replace(/.*src="([^"]*)".*/, '$1'))[0]
				if (this.verifierURL(lien) === true) {
					id = this.lien.match(/videoId=(.*?)&vignette/)[1]
					this.support = { lien: lien, vignette: 'https://i.ytimg.com/vi/' + id + '/default.jpg', fichier: '', type: 'video' }
					this.fermerModaleAjouterMedia()
				}
			} else if (this.verifierURL(this.lien) === true && regExpYT.test(this.lien) === true) {
				id = this.lien.match(/^.*(youtu\.be\/|v\/|u\/\w\/|embed\/|shorts\/|watch\?v=|&v=)([^#&?]*).*/)[2]
				this.support = { lien: 'https://www.youtube-nocookie.com/embed/' + id, vignette: 'https://i.ytimg.com/vi/' + id + '/default.jpg', fichier: '', type: 'video' }
				this.fermerModaleAjouterMedia()
			}
		},
		verifierURL (lien) {
			let url
			try {
				url = new URL(lien)
			} catch (_) {
				return false
			}
			return url.protocol === 'http:' || url.protocol === 'https:'
		},
		televerserMedia (event, interaction) {
			this.fermerModaleAjouterMedia()
			const champ = event.target
			const formats = ['jpg', 'jpeg', 'png', 'gif', 'mp3', 'wav', 'm4a', 'ogg']
			const extension = champ.files[0].name.substr(champ.files[0].name.lastIndexOf('.') + 1).toLowerCase()
			if (champ.files && champ.files[0] && formats.includes(extension) && champ.files[0].size < (this.limite * 1024 * 1000)) {
				this.chargement = 'media'
				const fichier = champ.files[0]
				const formulaire = new FormData()
				formulaire.append('code', this.code)
				formulaire.append('fichier', fichier)
				formulaire.append('nomfichier', fichier.name)
				axios.post(this.hote + '/api/televerser-media', formulaire, {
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
						if (interaction === 'Sondage') {
							this.$parent.message = this.$t('pasAutoriseModifierSondage')
						} else if (interaction === 'Questionnaire') {
							this.$parent.message = this.$t('pasAutoriseModifierQuestionnaire')
						}
					} else {
						this.support = donnees
						this.medias.push(donnees.fichier)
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
		ajouterQuestion (interaction) {
			if (interaction === 'Sondage') {
				this.questions.push({ question: '', support: {}, option: 'choix-unique', items: [{ texte: '' }, { texte: '' }] })
			} else if (interaction === 'Questionnaire') {
				this.questions.push({ question: '', support: {}, option: 'choix-unique', items: [{ texte: '', reponse: false }, { texte: '', reponse: false }], reponses: '', retroaction: { correcte: '', incorrecte: '' }, points: 1000, temps: 20 })
			}
			const indexQuestion = this.questions.length - 1
			this.$nextTick(function () {
				this.accordeonOuvert = indexQuestion
				setTimeout(function () {
					document.querySelector('#question' + indexQuestion + ' .question textarea').focus()
				}, 10)
			}.bind(this))
		},
		deplacerQuestion (event) {
			if (this.accordeonOuvert === event.oldIndex) {
				this.$nextTick(function () {
					this.accordeonOuvert = event.newIndex
				}.bind(this))
			}
		},
		supprimerQuestion (indexQuestion) {
			if (this.questions[indexQuestion].hasOwnProperty('items')) {
				this.questions[indexQuestion].items.forEach(function (item) {
					if (item.image !== '') {
						this.corbeille.push(item.image)
					}
				}.bind(this))
			}
			this.questions.splice(indexQuestion, 1)
			this.accordeonOuvert = -1
		},
		dupliquerQuestion (indexQuestion) {
			const medias = []
			if (this.questions[indexQuestion].support.hasOwnProperty('image') && this.questions[indexQuestion].support.image !== '') {
				medias.push(this.questions[indexQuestion].support.image)
			}
			if (this.questions[indexQuestion].hasOwnProperty('items')) {
				this.questions[indexQuestion].items.forEach(function (item) {
					if (item.hasOwnProperty('image') && item.image && item.image !== '') {
						medias.push(item.image)
					}
				})
			}
			if (this.questions[indexQuestion].support.hasOwnProperty('audio') && this.questions[indexQuestion].support.audio !== '') {
				medias.push(this.questions[indexQuestion].support.audio)
			}
			if (this.questions[indexQuestion].hasOwnProperty('items')) {
				this.questions[indexQuestion].items.forEach(function (item) {
					if (item.hasOwnProperty('audio') && item.audio && item.audio !== '') {
						medias.push(item.audio)
					}
				})
			}
			if (medias.length > 0) {
				this.chargement = 'media'
				axios.post(this.hote + '/api/dupliquer-medias', {
					code: this.code,
					medias: medias
				}).then(function (reponse) {
					this.chargement = ''
					const donnees = reponse.data
					if (donnees === 'medias_dupliques') {
						const question = JSON.parse(JSON.stringify(this.questions[indexQuestion]))
						if (question.support.hasOwnProperty('image') && question.support.image !== '') {
							question.support.image = 'dup-' + question.support.image
							this.medias.push(question.support.image)
						} else if (question.support.hasOwnProperty('audio') && question.support.audio !== '') {
							question.support.audio = 'dup-' + question.support.audio
							this.medias.push(question.support.audio)
						}
						if (question.hasOwnProperty('items')) {
							question.items.forEach(function (item) {
								if (item.hasOwnProperty('image') && item.image !== '') {
									item.image = 'dup-' + item.image
									this.medias.push(item.image)
								}
								if (item.hasOwnProperty('audio') && item.audio !== '') {
									item.audio = 'dup-' + item.audio
									this.medias.push(item.audio)
								}
							}.bind(this))
						}
						this.questions.push(question)
						const indexNouvelleQuestion = this.questions.length - 1
						this.$nextTick(function () {
							this.accordeonOuvert = indexNouvelleQuestion
							setTimeout(function () {
								if (document.querySelector('#question' + indexNouvelleQuestion + ' textarea')) {
									document.querySelector('#question' + indexNouvelleQuestion + ' textarea').focus()
								}
							}, 10)
						}.bind(this))
					} else {
						this.$parent.message = this.$t('erreurCommunicationServeur')
					}
				}.bind(this)).catch(function () {
					this.chargement = ''
					this.$parent.message = this.$t('erreurCommunicationServeur')
				}.bind(this))
			} else {
				const question = JSON.parse(JSON.stringify(this.questions[indexQuestion]))
				this.questions.push(question)
				const indexNouvelleQuestion = this.questions.length - 1
				this.$nextTick(function () {
					this.accordeonOuvert = indexNouvelleQuestion
					setTimeout(function () {
						if (document.querySelector('#question' + indexNouvelleQuestion + ' textarea')) {
							document.querySelector('#question' + indexNouvelleQuestion + ' textarea').focus()
						}
					}, 10)
				}.bind(this))
			}
		},
		ajouterItem (indexQuestion, interaction) {
			if (interaction === 'Sondage') {
				this.questions[indexQuestion].items.push({ texte: '' })
			} else if (interaction === 'Questionnaire') {
				this.questions[indexQuestion].items.push({ texte: '', reponse: false })
			}
			const indexItem = this.questions[indexQuestion].items.length - 1
			this.$nextTick(function () {
				document.querySelector('#item' + indexQuestion + '_' + indexItem + ' textarea').focus()
			})
		},
		supprimerItem (indexQuestion, indexItem) {
			if (this.questions[indexQuestion].items.length > 1) {
				if (this.questions[indexQuestion].items[indexItem].image !== '') {
					this.corbeille.push(this.questions[indexQuestion].items[indexItem].image)
				}
				this.questions[indexQuestion].items.splice(indexItem, 1)
			}
		},
		televerserMediaQuestion (indexQuestion, indexItem, interaction) {
			this.modale = ''
			this.$emit('modale', false)
			let champ = document.querySelector('#televerser-media' + indexQuestion + '_' + indexItem)
			if (indexItem === 'support') {
				champ = document.querySelector('#televerser-support' + indexQuestion)
			}
			const formats = ['jpg', 'jpeg', 'png', 'gif', 'mp3', 'wav', 'm4a', 'ogg']
			const extension = champ.files[0].name.substr(champ.files[0].name.lastIndexOf('.') + 1).toLowerCase()
			if (champ.files && champ.files[0] && formats.includes(extension) && champ.files[0].size < (this.limite * 1024 * 1000)) {
				if (indexItem === 'support') {
					this.chargement = 'support' + indexQuestion
				} else {
					this.chargement = 'media' + indexQuestion + '_' + indexItem
				}
				const fichier = champ.files[0]
				const formulaire = new FormData()
				formulaire.append('code', this.code)
				formulaire.append('fichier', fichier)
				formulaire.append('nomfichier', fichier.name)
				axios.post(this.hote + '/api/televerser-media', formulaire, {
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
						if (interaction === 'Sondage') {
							this.$parent.message = this.$t('pasAutoriseModifierSondage')
						} else if (interaction === 'Questionnaire') {
							this.$parent.message = this.$t('pasAutoriseModifierQuestionnaire')
						}
					} else {
						const type = donnees.type
						if (indexItem === 'support' && type === 'image') {
							this.questions[indexQuestion].support = { image: donnees.fichier, alt: donnees.alt }
						} else if (indexItem === 'support' && type === 'audio') {
							this.questions[indexQuestion].support = { audio: donnees.fichier }
						} else if (indexItem !== 'support') {
							const item = this.questions[indexQuestion].items[indexItem]
							if (type === 'image') {
								item.image = donnees.fichier
								item.alt = donnees.alt
								if (item.hasOwnProperty('audio')) {
									delete item.audio
								}
							} else {
								item.audio = donnees.fichier
								if (item.hasOwnProperty('image')) {
									delete item.image
									delete item.alt
								}
							}
						}
						this.medias.push(donnees.fichier)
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
				this.$parent.message = this.$t('formatFichierNonAccepte')
			} else if (champ.files[0].size >= (this.limite * 1024 * 1000)) {
				champ.value = ''
				this.$parent.message = this.$t('tailleMaximaleFichier', { taille: this.limite })
			}
		},
		afficherSupport (indexQuestion, fichier, alt, type) {
			this.indexQuestion = indexQuestion
			this.media = { fichier: fichier, type: type }
			this.alt = alt
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'media-question'
			this.$emit('modale', true)
			this.$nextTick(function () {
				document.querySelector('.modale .fermer').focus()
			})
		},
		afficherMediaQuestion (indexQuestion, fichier, alt, indexItem, type) {
			this.indexQuestion = indexQuestion
			this.media = { fichier: fichier, type: type }
			this.alt = alt
			this.indexItem = indexItem
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'media-question'
			this.$emit('modale', true)
			this.$nextTick(function () {
				document.querySelector('.modale .fermer').focus()
			})
		},
		supprimerMediaQuestion (indexQuestion, indexItem) {
			if (indexItem === 'support') {
				this.questions[indexQuestion].support = {}
			} else if (indexItem !== 'support') {
				const item = this.questions[indexQuestion].items[indexItem]
				if (this.media.type === 'image') {
					item.image = ''
					item.alt = ''
					if (item.hasOwnProperty('audio')) {
						delete item.audio
					}
				} else if (this.media.type === 'audio') {
					item.audio = ''
					if (item.hasOwnProperty('image')) {
						delete item.image
						delete item.alt
					}
				}
			}
			this.fermerModaleMediaQuestion()
		},
		fermerModaleMediaQuestion () {
			this.modale = ''
			this.media = {}
			if (this.alt !== '' && this.indexItem === -1 && Object.keys(this.questions[this.indexQuestion].support).length > 0) {
				this.questions[this.indexQuestion].support.alt = this.alt
			} else if (this.alt !== '' && this.indexItem !== -1) {
				this.questions[this.indexQuestion].items[this.indexItem].alt = this.alt
			}
			this.alt = ''
			this.indexItem = -1
			this.indexQuestion = -1
			this.$emit('modale', false)
			this.gererFocus()
		},
		afficherMedia (media, alt, type) {
			if (type === 'video') {
				this.media = { lien: media, type: type }
			} else if (type === 'image') {
				this.media = { fichier: media, type: type }
				this.alt = alt
			} else {
				this.media = { fichier: media, type: type }
			}
			this.elementPrecedent = (document.activeElement || document.body)
			this.modale = 'media'
			this.$emit('modale', true)
			this.$nextTick(function () {
				document.querySelector('.modale .bouton').focus()
			})
		},
		supprimerMedia () {
			this.fermerModaleMedia()
			this.support = {}
		},
		fermerModaleMedia () {
			this.modale = ''
			if (this.alt !== '') {
				this.support.alt = this.alt
			}
			this.media = {}
			this.alt = ''
			this.$emit('modale', false)
			this.gererFocus()
		},
		gererFocus () {
			if (this.elementPrecedent) {
				this.elementPrecedent.focus()
				this.elementPrecedent = null
			}
		},
		gererClavier (event) {
			if (event.key === 'Escape' && this.modale === 'ajouter-media') {
				this.fermerModaleAjouterMedia()
			} else if (event.key === 'Escape' && this.modale === 'media') {
				this.fermerModaleMedia()
			} else if (event.key === 'Escape' && (this.modale === 'media-question')) {
				this.fermerModaleMediaQuestion()
			} else if (event.key === 'Escape' && this.modale !== '') {
				this.modale = ''
				this.$emit('modale', false)
				this.gererFocus()
			}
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
