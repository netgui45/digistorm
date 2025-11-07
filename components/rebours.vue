<template>
	<div id="rebours" :class="{'rouge': parseInt(texteSecondes) < 6}">
		<span class="minutes">{{ texteMinutes }}</span>
		<span class="separateur">:</span>
		<span class="secondes">{{ texteSecondes }}</span>
	</div>
</template>

<script>
export default {
	name: 'Rebours',
	props: {
		date: Number,
		secondes: Number,
		indexQuestion: Number
	},
	data () {
		return {
			texteMinutes: '',
			texteSecondes: '',
			duree: '',
			decompte: '',
			tempsRestant: '',
			tempsEcoule: false
		}
	},
	watch: {
		indexQuestion: function () {
			this.tempsEcoule = false
			if (this.secondes < 10) {
				this.texteSecondes = '0' + this.secondes
			} else {
				this.texteSecondes = this.secondes
			}
			if (this.minutes < 10) {
				this.texteMinutes = '0' + this.minutes
			} else {
				this.texteMinutes = this.minutes
			}
			if (this.decompte !== '') {
				clearInterval(this.decompte)
				this.decompte = ''
			}
			this.demarrer(0)
		}
	},
	created () {
		this.minutes = Math.floor((this.secondes / 60) % 60)
		const dateDebut = Date.parse(new Date(this.date))
		const dateFin =  Date.parse(new Date(dateDebut + (((this.minutes * 60) + (this.secondes - 1)) * 1000)))
		const dateActuelle = Date.parse(new Date())
		if ((dateActuelle - dateDebut) > (dateFin - dateDebut)) {
			this.$emit('tempsEcoule')
			this.tempsEcoule = true
			this.texteSecondes = '00'
			this.texteMinutes = '00'
		}
	},
	mounted () {
		if (!this.tempsEcoule) {
			if (this.secondes < 10) {
				this.texteSecondes = '0' + this.secondes
			} else {
				this.texteSecondes = this.secondes
			}
			if (this.minutes < 10) {
				this.texteMinutes = '0' + this.minutes
			} else {
				this.texteMinutes = this.minutes
			}
			this.demarrer(0)
		}
	},
	methods: {
		demarrer (laps) {
			if (laps === 0) {
				const date = Date.parse(new Date(this.date))
				this.duree = new Date(date + (((parseInt(this.texteMinutes) * 60) + (parseInt(this.texteSecondes) - 1)) * 1000))
			} else {
				this.duree = laps
			}
			this.decompter()
			this.decompte = setInterval(this.decompter, 1000)
		},
		decompter () {
			const temps = this.calculerTempsRestant(this.duree)
			if (temps.secondes < 10) {
				this.texteSecondes = '0' + temps.secondes
			} else {
				this.texteSecondes = temps.secondes
			}
			if (temps.minutes < 10) {
				this.texteMinutes = '0' + temps.minutes
			} else {
				this.texteMinutes = temps.minutes
			}
			if (temps.total <= 0) {
				clearInterval(this.decompte)
				this.decompte = ''
				this.$emit('tempsEcoule')
			}
		},
		calculerTempsRestant (d) {
			const temps = Date.parse(d) - Date.parse(new Date())
			const secondes = Math.floor((temps / 1000) % 60)
			const minutes = Math.floor((temps / 1000 / 60) % 60)
			return { total: temps, minutes: minutes, secondes: secondes }
		}
	}
}
</script>

<style>
#rebours {
	padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
	letter-spacing: 1px;
	text-indent: 1px;
	line-height: 1;
}

#rebours.rouge {
	color: #ff6259;
}

#rebours .separateur {
	padding: 0 1px;
}
</style>
