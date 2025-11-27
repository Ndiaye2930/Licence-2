from datetime import date
from django.shortcuts import render, redirect
from django.http import JsonResponse
from django.contrib import messages
from django.utils import timezone
from django.contrib.auth import authenticate, login
from django.contrib.auth.decorators import login_required, user_passes_test
from django.db.models import Count
from django.shortcuts import render, get_object_or_404, redirect
from .forms import PatientRegisterForm, ResultatPrestationForm
from django.http import HttpResponseForbidden
from django.contrib.auth import logout
from .forms import DiagnosticForm
from django.forms import modelformset_factory
from .models import Ordonnance, OrdonnanceMedicament, Medicament
from .forms import OrdonnanceMedicamentForm
from datetime import datetime, timedelta
from .models import User, Patient, Medecin, RendezVous, Prestation, Consultation
from .models import RendezVous, Consultation, Patient, Antecedent
from django.contrib import messages as django_messages
from datetime import datetime
from .forms import PatientRegisterForm
from django.conf import settings
from .forms import RendezVousForm
from .forms import AntecedentForm  # formulaire ModelForm pour Antecedent à créer
 
# ========== Authentification ==========
def login_view(request):
    if request.method == 'POST':
        username = request.POST['username']
        password = request.POST['password']
        user = authenticate(request, username=username, password=password)
        if user:
            login(request, user)
            return redirect('dashboard')
        else:
            return render(request, 'login.html', {'error': "Identifiants invalides."})
    return render(request, 'login.html')


def register_patient(request):
    if request.method == 'POST':
        form = PatientRegisterForm(request.POST, request.FILES)
        if form.is_valid():
            user = form.save(commit=False)
            user.first_name = form.cleaned_data['prenom']
            user.last_name = form.cleaned_data['nom']
            user.photo = form.cleaned_data['photo']
            user.role = 'patient'
            user.save()

            Patient.objects.create(
                user=user,
                code=form.cleaned_data['code'],
                prenom=form.cleaned_data['prenom'],
                nom=form.cleaned_data['nom']
            )
            messages.success(request, "Votre compte a été créé avec succès. Veuillez vous connecter.")
            return redirect('login')
    else:
        form = PatientRegisterForm()
    return render(request, 'register.html', {'form': form})


# ========== Redirection par rôle ==========
@login_required
def dashboard_redirect(request):
    role = request.user.role
    if role == 'patient':
        return redirect('dashboard_patient')
    elif role == 'medecin':
        return redirect('dashboard_medecin')
    elif role == 'secretaire':
        return redirect('dashboard_secretaire')
    elif role == 'responsable':
        return redirect('dashboard_responsable')
    return redirect('login')


# ========== Dashboards ==========
@login_required
def dashboard_patient(request):
    patient = get_object_or_404(Patient, user=request.user)
    rendezvous = RendezVous.objects.filter(patient=patient).order_by('-date', '-heure')
    medecins = Medecin.objects.all()
    prestations = Prestation.objects.all()
    messages = django_messages.get_messages(request)
    
    return render(request, 'dashboards/patient.html', {
        'patient': patient,
        'rendezvous': rendezvous,
        'medecins': medecins,
        'prestations': prestations,
        'messages': messages,
    })


@login_required
def dashboard_medecin(request):
    return render(request, 'dashboards/medecin.html')


@login_required
def dashboard_secretaire(request):
    today = date.today()
    
    rdv_en_attente = RendezVous.objects.filter(etat='en_attente', date=today).count()
    rdv_valides = RendezVous.objects.filter(etat='valide', date=today).count()
    rdv_annules = RendezVous.objects.filter(etat='annule', date=today).count()

    return render(request, 'dashboards/secretaire.html', {
        'rdv_en_attente': rdv_en_attente,
        'rdv_valides': rdv_valides,
        'rdv_annules': rdv_annules,
        'today': today
    })


@login_required
def dashboard_responsable(request):
    if request.user.role != 'responsable':
        return redirect('dashboard')

    today = date.today()

    # Comptes globaux
    nb_medecins = Medecin.objects.count()
    nb_patients = Patient.objects.count()
    nb_prestations = Prestation.objects.count()
    nb_rdv_total = RendezVous.objects.count()

    # Comptes du jour
    rdv_today = RendezVous.objects.filter(date=today)
    rdv_valides = rdv_today.filter(etat='valide').count()
    rdv_en_attente = rdv_today.filter(etat='en_attente').count()
    rdv_annules = rdv_today.filter(etat='annule').count()

    # Prestations selon état
    prestations_attente = Prestation.objects.filter(etat='en_attente').count()
    prestations_valides = Prestation.objects.filter(etat='valide').count()
    prestations_annulees = Prestation.objects.filter(etat='annule').count()

    context = {
        'nb_medecins': nb_medecins,
        'nb_patients': nb_patients,
        'nb_prestations': nb_prestations,
        'nb_rdv_total': nb_rdv_total,

        'rdv_valides': rdv_valides,
        'rdv_en_attente': rdv_en_attente,
        'rdv_annules': rdv_annules,

        'prestations_attente': prestations_attente,
        'prestations_valides': prestations_valides,
        'prestations_annulees': prestations_annulees,

        'today': today
    }

    return render(request, 'dashboards/responsable.html', context)



# ========== Prise de rendez-vous ==========
 
def demander_rendezvous(request):
    if request.method == 'POST':
        medecin_id = request.POST.get('medecin')
        date_rdv = request.POST.get('date')
        heure = request.POST.get('heure')

        if not (medecin_id and date_rdv and heure):
            messages.error(request, "Tous les champs sont requis.")
            return redirect('demander_rendezvous')

        try:
            # Convertir en datetime aware
            date_heure_rdv = datetime.strptime(f"{date_rdv} {heure}", "%Y-%m-%d %H:%M")
            date_heure_rdv = timezone.make_aware(date_heure_rdv, timezone.get_current_timezone())
        except ValueError:
            messages.error(request, "Format de date ou d'heure invalide.")
            return redirect('demander_rendezvous')

        if date_heure_rdv < timezone.now():
            messages.error(request, "La date ou l'heure du rendez-vous est déjà passée.")
            return redirect('demander_rendezvous')

        medecin = get_object_or_404(Medecin, id=medecin_id)
        patient = get_object_or_404(Patient, user=request.user)

        # Vérifie si ce créneau est déjà pris (compare date ET heure)
        if RendezVous.objects.filter(medecin=medecin, date=date_heure_rdv.date(), heure=date_heure_rdv.time()).exists():
            messages.error(request, "Ce créneau est déjà réservé.")
            return redirect('demander_rendezvous')

        # Création du rendez-vous avec date et heure séparés
        RendezVous.objects.create(
            patient=patient,
            medecin=medecin,
            type='consultation',  # ou autre selon ton formulaire
            date=date_heure_rdv.date(),
            heure=date_heure_rdv.time()
        )

        messages.success(request, "Votre rendez-vous a été pris avec succès.")
        return redirect('dashboard_patient')

    # GET: afficher formulaire
    medecins = Medecin.objects.all()
    return render(request, 'dashboards/patient.html', {'medecins': medecins})
 # ========== Validation secrétaire ==========
def is_secretaire(user):
    return user.is_authenticated and user.role == 'secretaire'

@user_passes_test(is_secretaire)
def valider_rendezvous(request):
    demandes = RendezVous.objects.filter(etat='en_attente').order_by('date', 'heure')

    if request.method == 'POST':
        action = request.POST.get('action')
        rdv_id = request.POST.get('rdv_id')
        rdv = get_object_or_404(RendezVous, id=rdv_id)

        if action == 'valider':
            rdv.etat = 'valide'
            messages.success(request, "Le rendez-vous a été validé avec succès.")
        elif action == 'annuler':
            now = timezone.now()
            rdv_datetime = datetime.combine(rdv.date, rdv.heure)
            # Convertir rdv_datetime en timezone-aware
            rdv_datetime = timezone.make_aware(rdv_datetime)

            if rdv_datetime - now < timedelta(hours=48):
                messages.error(request, "Impossible d’annuler un rendez-vous à moins de 48h.")
                return redirect('valider_rendezvous')
            rdv.etat = 'annule'
            messages.success(request, "Le rendez-vous a été annulé avec succès.")

        rdv.save()
        return redirect('valider_rendezvous')

    return render(request, 'dashboards/secretaire_valider.html', {'demandes': demandes})




# Affichage des antécédents (si page patient / consultation)
def voir_antecedents(request, patient_id):
    patient = get_object_or_404(Patient, id=patient_id)
    antecedents = Antecedent.objects.filter(patient=patient)
    return render(request, 'dashboards/antecedents.html', {'antecedents': antecedents, 'patient': patient})



 
# Ajout d’un antécédent pour un patient 

@login_required
def ajouter_antecedent(request, patient_id):
    patient = get_object_or_404(Patient, id=patient_id)

    if request.method == 'POST':
        form = AntecedentForm(request.POST)
        if form.is_valid():
            antecedent = form.save(commit=False)
            antecedent.patient = patient
            antecedent.save()
            messages.success(request, "L'antécédent a bien été ajouté.")
            return redirect('voir_antecedents', patient_id=patient.id)
    else:
        form = AntecedentForm()

    return render(request, 'dashboards/ajouter_antecedent.html', {
        'form': form,
        'patient': patient,
    })

# Création d’un rendez-vous à la fin d’une consultation
def ajouter_rdv_apres_consultation(request, consultation_id):
    consultation = get_object_or_404(Consultation, id=consultation_id)
    patient = consultation.patient

    if request.method == 'POST':
        form = RendezVousForm(request.POST)
        if form.is_valid():
            nouveau_rdv = form.save(commit=False)
            nouveau_rdv.patient = patient
            nouveau_rdv.save()
            messages.success(request, "✅ Rendez-vous ajouté avec succès.")
            return redirect('detail_consultation', consultation_id=consultation.id)
    else:
        form = RendezVousForm()

    return render(request, 'rendezvous/ajouter_apres_consultation.html', {
        'form': form,
        'consultation': consultation
    })


# Suppression sécurisée d’un rendez-vous
def annuler_rendezvous(request, rdv_id):
    rendezvous = get_object_or_404(RendezVous, id=rdv_id)
    if timezone.now() + timedelta(hours=48) > rendezvous.date_heure:
        messages.error(request, "❌ Impossible d’annuler ce rendez-vous à moins de 48h.")
        return redirect('liste_rendezvous')
    rendezvous.delete()
    messages.success(request, "✅ Rendez-vous annulé avec succès.")
    return redirect('liste_rendezvous')





# ========== Vue patient : rendez-vous et consultations ==========
@login_required
def mes_rendezvous(request):
    if request.user.role != 'patient':
        return redirect('dashboard')

    patient = Patient.objects.get(user=request.user)
    now = timezone.now().date()
    rendezvous = RendezVous.objects.filter(
        patient=patient,
        date__gte=now
    ).order_by('date', 'heure')

    return render(request, 'dashboards/patient_rendezvous.html', {
        'rendezvous': rendezvous
    })



@login_required
def mes_consultations(request):
    if request.user.role != 'patient':
        return redirect('dashboard')

    patient = Patient.objects.get(user=request.user)
    consultations = Consultation.objects.filter(rendezvous__patient=patient, rendezvous__etat='valide')

    return render(request, 'dashboards/patient_consultations.html', {
        'consultations': consultations
    })

@login_required
def detail_consultation(request, id):
    consultation = get_object_or_404(Consultation, id=id)

    if request.user.role == 'patient' and consultation.rendezvous.patient.user != request.user:
        return redirect('dashboard')

    ordonnance = getattr(consultation, 'ordonnance', None)
    medicaments_posologies = []

    if ordonnance:
        medicaments_posologies = ordonnance.ordonnancemedicament_set.select_related('medicament').all()

    if request.user.role == 'medecin':
        if request.method == 'POST':
            form = DiagnosticForm(request.POST, instance=consultation)
            if form.is_valid():
                form.save()
                messages.success(request, "Consultation mise à jour avec succès.")
                return redirect('consultation_detail', id=id)
        else:
            form = DiagnosticForm(instance=consultation)
    else:
        form = None

    return render(request, 'dashboards/consultation_detail.html', {
        'consultation': consultation,
        'ordonnance': ordonnance,
        'medicaments_posologies': medicaments_posologies,
        'form': form,
    })


# ========== Statistiques ==========
@login_required
def statistiques_du_jour(request):
    """Affiche les statistiques du jour pour les rôles : medecin, responsable, secretaire.
    """
    if request.user.role not in ['medecin', 'responsable', 'secretaire']:
        return redirect('dashboard')

    today = date.today()

    # Consultations du jour
    consultations = Consultation.objects.filter(rendezvous__date=today)
    consultations_annulees = RendezVous.objects.filter(date=today, etat='annule', type='consultation')
    prestations = RendezVous.objects.filter(date=today, type='prestation', etat='valide')

    # Consultations annulées du jour
    consultations_annulees = RendezVous.objects.filter(
        date=today,
        etat='annule',
        type='consultation'
    )

    # Prestations du jour
    prestations = RendezVous.objects.filter(
        date=today,
        type='prestation',
        etat='valide'
    )

    # Médecins disponibles (pas de RDV validé ce jour)
    medecins_dispos = Medecin.objects.exclude(
        rendezvous__date=today,
        rendezvous__etat='valide'
    ).distinct()

    return render(request, 'dashboards/statistiques.html', {
        'nb_consultations': consultations.count(),  # Nombre de consultations
        'nb_annulees': consultations_annulees.count(),  # Nombre de consultations annulées
        'nb_prestations': prestations.count(),  # Nombre de prestations
        'nb_medecins_dispos': medecins_dispos.count(),  # Nombre de médecins disponibles
        'today': today,  # Date du jour
        'nb_consultations': consultations.count(),
        'nb_annulees': consultations_annulees.count(),
        'nb_prestations': prestations.count(),
        'nb_medecins_dispos': medecins_dispos.count(),
        'today': today,  # ✅ à ajouter

    })
def is_responsable(user):
    return user.is_authenticated and user.role == 'responsable'

@user_passes_test(is_responsable)
def prestations_liste(request):
    prestations = Prestation.objects.all().order_by('-date_realisation')
    return render(request, 'dashboards/prestations_liste.html', {'prestations': prestations})

@user_passes_test(is_responsable)
def prestation_detail(request, pk):
    prestation = get_object_or_404(Prestation, pk=pk)
    return render(request, 'dashboards/prestation_detail.html', {'prestation': prestation})
@user_passes_test(is_responsable)
def prestation_annuler(request, pk):
    prestation = get_object_or_404(Prestation, pk=pk)
    prestation.etat = 'annule'
    prestation.save()
    messages.success(request, "Prestation annulée avec succès.")
    return redirect('prestations_liste')
@user_passes_test(is_responsable)
def prestation_valider_resultats(request, pk):
    prestation = get_object_or_404(Prestation, pk=pk)
    if request.method == 'POST':
        form = ResultatPrestationForm(request.POST, request.FILES, instance=prestation)
        if form.is_valid():
            prestation = form.save(commit=False)
            prestation.etat = 'valide'
            prestation.save()
            messages.success(request, "Résultats importés et prestation validée.")
            return redirect('prestations_liste')
    else:
        form = ResultatPrestationForm(instance=prestation)
    return render(request, 'dashboards/prestation_import_resultats.html', {
        'form': form,
        'prestation': prestation,
    })

@login_required
def dashboard_filtre(request):
    # Récupération des filtres
    date_filter = request.GET.get('date')
    medecin_id = request.GET.get('medecin')
    type_rdv = request.GET.get('type')
    etat = request.GET.get('etat')

    rendezvous = RendezVous.objects.all()

    if date_filter:
        rendezvous = rendezvous.filter(date=date_filter)
    if medecin_id:
        rendezvous = rendezvous.filter(medecin_id=medecin_id)
    if type_rdv:
        rendezvous = rendezvous.filter(type=type_rdv)
    if etat:
        rendezvous = rendezvous.filter(etat=etat)

    medecins = Medecin.objects.all()

    # Comptage par état pour le graphique (sur l’ensemble filtré)
    stats_etat = rendezvous.values('etat').annotate(count=Count('etat'))
    stats_dict = {'valide': 0, 'en_attente': 0, 'annule': 0}
    for item in stats_etat:
        stats_dict[item['etat']] = item['count']

    context = {
        'rendezvous': rendezvous.order_by('date', 'heure'),
        'medecins': medecins,
        'date_filter': date_filter or '',
        'medecin_id': int(medecin_id) if medecin_id else '',
        'type_rdv': type_rdv or '',
        'etat': etat or '',
        'stats_etat': stats_dict,
    }
    return render(request, 'dashboards/dashboard_filtre.html', context)

@login_required
def logout_view(request):
    logout(request)
    return redirect('login')  # Redirige vers la page de conne


@login_required
def rendezvous_medecin(request):
    if request.user.role != 'medecin':
        return redirect('dashboard')

    medecin = Medecin.objects.get(user=request.user)
    rdvs = RendezVous.objects.filter(
        medecin=medecin,
        date=date.today(),
        etat='valide'
    ).order_by('heure')

    return render(request, 'dashboards/medecin_rendezvous.html', {
        'rendezvous': rdvs
    })
@login_required
def consultations_medecin(request):
    if request.user.role != 'medecin':
        return redirect('dashboard')

    medecin = Medecin.objects.get(user=request.user)
    consultations = Consultation.objects.filter(
        rendezvous__medecin=medecin,
        rendezvous__etat='valide'
    ).order_by('-rendezvous__date')

    return render(request, 'dashboards/medecin_consultations.html', {
        'consultations': consultations
        })
@login_required
def ajouter_diagnostic(request, rdv_id):
    if request.user.role != 'medecin':
        return redirect('dashboard')

    rdv = get_object_or_404(RendezVous, id=rdv_id, medecin__user=request.user, etat='valide')

    try:
        consultation = Consultation.objects.get(rendezvous=rdv)
    except Consultation.DoesNotExist:
        consultation = Consultation(
            rendezvous=rdv,
            medecin=rdv.medecin  # ✅ On définit ici avant le save
        )
        consultation.save()

    if request.method == 'POST':
        form = DiagnosticForm(request.POST, instance=consultation)
        if form.is_valid():
            form.save()
            messages.success(request, "Diagnostic enregistré avec succès.")
            return redirect('ajouter_ordonnance', consultation_id=consultation.id)
    else:
        form = DiagnosticForm(instance=consultation)

    return render(request, 'dashboards/ajouter_diagnostic.html', {
        'form': form,
        'rendezvous': rdv,
    })


@login_required
def dashboard_medecin(request):
    # On récupère l'objet User connecté
    user = request.user
    today = date.today()

    # ✅ On récupère l'objet Medecin lié à ce user
    medecin = get_object_or_404(Medecin, user=user)

    # ✅ Requêtes basées sur l'objet Medecin (et non sur User)
    rdv_today = RendezVous.objects.filter(medecin=medecin, date=today)
    consultations_count = Consultation.objects.filter(medecin=medecin).count()
    en_attente_count = rdv_today.filter(etat='en_attente').count()

    return render(request, 'dashboards/medecin.html', {
        'rdv_count': rdv_today.count(),
        'consultations_count': consultations_count,
        'en_attente_count': en_attente_count,
        'patients_du_jour': rdv_today.order_by('heure'),
        'today': today
    })
    
@login_required
def ajouter_ordonnance(request, consultation_id):
    consultation = get_object_or_404(Consultation, id=consultation_id)

    # Crée ou récupère l’ordonnance liée à la consultation
    ordonnance, created = Ordonnance.objects.get_or_create(consultation=consultation)

    # Formset pour gérer plusieurs OrdonnanceMedicament
    OrdMedFormSet = modelformset_factory(
        OrdonnanceMedicament,
        form=OrdonnanceMedicamentForm,
        extra=1,
        can_delete=True
    )

    if request.method == 'POST':
        formset = OrdMedFormSet(request.POST, queryset=OrdonnanceMedicament.objects.filter(ordonnance=ordonnance))
        if formset.is_valid():
            instances = formset.save(commit=False)
            for instance in instances:
                instance.ordonnance = ordonnance
                instance.save()
            # Supprimer les éléments cochés comme supprimés
            for obj in formset.deleted_objects:
                obj.delete()
            messages.success(request, "Ordonnance enregistrée avec succès.")
            return redirect('detail_consultation', id=consultation.id)
    else:
        formset = OrdMedFormSet(queryset=OrdonnanceMedicament.objects.filter(ordonnance=ordonnance))

    return render(request, 'dashboards/ajouter_ordonnance.html', {
        'formset': formset,
        'consultation': consultation,
        'ordonnance': ordonnance,
    })