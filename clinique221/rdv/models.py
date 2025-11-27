from django.db import models
from django.contrib.auth.models import AbstractUser
from django.utils import timezone
 

# =======================
# Utilisateur personnalisé
# =======================
class User(AbstractUser):
    ROLE_CHOICES = (
        ('patient', 'Patient'),
        ('medecin', 'Médecin'),
        ('secretaire', 'Secrétaire'),
        ('responsable', 'Responsable Prestation'),
    )
    role = models.CharField(max_length=20, choices=ROLE_CHOICES)
    photo = models.ImageField(upload_to='users/', null=True, blank=True)

    def __str__(self):
        return f"{self.username} ({self.get_role_display()})"

# =======================
# Antécédents médicaux
# =======================
class Antecedent(models.Model):
    libelle = models.CharField(max_length=100)
    patient = models.ForeignKey('patient', on_delete=models.CASCADE, null=True, blank=True)

    def __str__(self):
        return self.libelle

# =======================
# Patient
# =======================
class Patient(models.Model):
    user = models.OneToOneField(User, on_delete=models.CASCADE)
    code = models.CharField(max_length=10, unique=True)
    prenom = models.CharField(max_length=100)
    nom = models.CharField(max_length=100)
 
    def __str__(self):
        return f"{self.prenom} {self.nom} ({self.code})"

# =======================
# Médecin
# =======================
class Medecin(models.Model):
    SPECIALITES = (
        ('generaliste', 'Généraliste'),
        ('dentiste', 'Dentiste'),
        ('ophtalmologue', 'Ophtalmologue'),
        ('autre', 'Autre spécialité'),
    )
    user = models.OneToOneField(User, on_delete=models.CASCADE)
    specialite = models.CharField(max_length=50, choices=SPECIALITES)

    def __str__(self):
        return f"{self.user.get_full_name()} - {self.get_specialite_display()}"

# =======================
# Rendez-vous
# =======================
class RendezVous(models.Model):
    TYPE_CHOICES = (
        ('consultation', 'Consultation'),
        ('prestation', 'Prestation'),
    )
    ETAT_CHOICES = (
        ('en_attente', 'En attente'),
        ('valide', 'Validé'),
        ('annule', 'Annulé'),
    )
    patient = models.ForeignKey(Patient, on_delete=models.CASCADE)
    medecin = models.ForeignKey(Medecin, on_delete=models.SET_NULL, null=True, blank=True)
    type = models.CharField(max_length=20, choices=TYPE_CHOICES)
    date = models.DateField()
    heure = models.TimeField()
    etat = models.CharField(max_length=20, choices=ETAT_CHOICES, default='en_attente')
    date_creation = models.DateTimeField(auto_now_add=True)

    def peut_annuler(self):
        datetime_rdv = timezone.datetime.combine(self.date, self.heure)
        return (datetime_rdv - timezone.now()).total_seconds() > 48 * 3600

    def __str__(self):
        return f"{self.patient} - {self.type} - {self.date} à {self.heure}"

# =======================
# Médicament
# =======================
class Medicament(models.Model):
    code = models.CharField(max_length=10, unique=True)
    nom = models.CharField(max_length=100)

    def __str__(self):
        return f"{self.nom} ({self.code})"

# =======================
# Consultation
# =======================
class Consultation(models.Model):
    rendezvous = models.OneToOneField(RendezVous, on_delete=models.CASCADE)
    medecin = models.ForeignKey(Medecin, on_delete=models.CASCADE)
    temperature = models.FloatField(null=True, blank=True)
    tension = models.CharField(max_length=20, null=True, blank=True)
    prestations_prescrites = models.ManyToManyField('Prestation', blank=True)
    motif = models.TextField(null=True, blank=True)       # <-- ajouté ici
    diagnostic = models.TextField(null=True, blank=True)  # <-- ajouté ici

    def __str__(self):
        return f"Consultation {self.id} - {self.medecin.user.get_full_name()} - {self.rendezvous.date}"

# =======================
# Ordonnance
# =======================
class Ordonnance(models.Model):
    consultation = models.OneToOneField(Consultation, on_delete=models.CASCADE)
    medicaments = models.ManyToManyField(Medicament, through='OrdonnanceMedicament')

    def __str__(self):
        return f"Ordonnance n°{self.id} - {self.consultation}"

# =======================
# Ordonnance x Médicament (intermédiaire)
# =======================
class OrdonnanceMedicament(models.Model):
    medicament = models.ForeignKey(Medicament, on_delete=models.CASCADE)
    ordonnance = models.ForeignKey(Ordonnance, on_delete=models.CASCADE)
    posologie = models.TextField()

    def __str__(self):
        return f"{self.medicament} pour ordonnance {self.ordonnance.id}"

# =======================
# Prestation
# =======================
class Prestation(models.Model):
    nom = models.CharField(max_length=100)
    description = models.TextField()
    rendezvous = models.OneToOneField(RendezVous, on_delete=models.CASCADE, null=True, blank=True)
    etat = models.CharField(max_length=20, choices=RendezVous.ETAT_CHOICES, default='en_attente')
    date_realisation = models.DateField(null=True, blank=True)
    resultats = models.FileField(upload_to='resultats/', null=True, blank=True)
    responsable = models.ForeignKey(
        User, on_delete=models.SET_NULL, null=True,
        limit_choices_to={'role': 'responsable'}
    )

    def __str__(self):
        return f"{self.nom} ({self.date_realisation})"
