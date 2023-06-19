import axios from 'axios'

export { onBeforeRender }

async function onBeforeRender (pageContext) {
	let pageProps, erreur
	const code = pageContext.routeParams.code
	const reponse = await axios.post(pageContext.hote + '/api/recuperer-donnees-interaction', {
		code: code
	}, {
		headers: { 'Content-Type': 'application/json' }
	}).catch(function () {
		erreur = true
		pageProps = { erreur }
	})
	if (!reponse || !reponse.hasOwnProperty('data') || (reponse.data && reponse.data === 'erreur')) {
		erreur = true
		pageProps = { erreur }
	} else {
		const params = pageContext.params
		const hote = pageContext.hote
		const langues = pageContext.langues
		let identifiant, nom, langue, role, interactions, digidrive
		const id = params.id
		const mdp = params.mdp
		if (id && id !== '' && mdp && mdp !== '') {
			const rep = await axios.post(pageContext.hote + '/api/verifier-acces', {
				code: code,
				identifiant: id,
				motdepasse: atob(mdp)
			})
			if (rep.data.hasOwnProperty('message') && rep.data.message === 'interaction_debloquee') {
				identifiant = rep.data.identifiant
				nom = rep.data.nom
				langue = rep.data.langue
				role = rep.data.role
				interactions = rep.data.interactions
				digidrive = rep.data.digidrive
			}
		} else {
			identifiant = pageContext.identifiant
			nom = pageContext.nom
			langue = pageContext.langue
			role = pageContext.role
			interactions = pageContext.interactions
			digidrive = pageContext.digidrive
		}
		if (reponse.data.motdepasse === '' && reponse.data.identifiant !== identifiant) {
			erreur = true
			pageProps = { erreur }
		} else {
			const type = reponse.data.type
			const titre = reponse.data.titre
			const motdepasse = reponse.data.motdepasse
			const proprietaire = reponse.data.identifiant
			const donnees = reponse.data.donnees
			const reponses = reponse.data.reponses
			const sessions = reponse.data.sessions
			const statut = reponse.data.statut
			const session = reponse.data.session
			const titrePage = titre + ' - Digistorm by La Digitale'
			pageProps = { params, hote, langues, identifiant, nom, langue, role, interactions, digidrive, code, type, titre, motdepasse, proprietaire, donnees, reponses, sessions, statut, session, titrePage }
		}
	}
	return {
		pageContext: {
			pageProps
		}
	}
}
