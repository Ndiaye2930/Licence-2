from django.urls import path
from . import views
from django.contrib.auth.views import LogoutView

urlpatterns = [
    path('', views.login_view, name='login'),
    path('logout/', LogoutView.as_view(next_page='login'), name='logout'),
    path('dashboard/', views.dashboard_redirect, name='dashboard'),
    path('dashboard-patient/', views.dashboard_patient, name='dashboard_patient'),
    path('dashboard-medecin/', views.dashboard_medecin, name='dashboard_medecin'),
    path('dashboard-secretaire/', views.dashboard_secretaire, name='dashboard_secretaire'),
    path('dashboard-responsable/', views.dashboard_responsable, name='dashboard_responsable'),
    path('register/', views.register_patient, name='register'),
    path('demander-rendezvous/', views.demander_rendezvous, name='demander_rendezvous'),
    path('rendezvous-a-valider/', views.valider_rendezvous, name='valider_rendezvous'),
    path('mes-rendezvous/', views.mes_rendezvous, name='mes_rendezvous'),
    path('mes-consultations/', views.mes_consultations, name='mes_consultations'),
    path('consultation/<int:id>/', views.detail_consultation, name='detail_consultation'),
    path('statistiques/', views.statistiques_du_jour, name='statistiques'),
    path('prestations/', views.prestations_liste, name='prestations_liste'),
    path('prestations/<int:pk>/', views.prestation_detail, name='prestation_detail'),
    path('prestations/<int:pk>/annuler/', views.prestation_annuler, name='prestation_annuler'),
    path('prestations/<int:pk>/resultats/', views.prestation_valider_resultats, name='prestation_valider_resultats'),
    path('dashboard/filtre/', views.dashboard_filtre, name='dashboard_filtre'),
    path('logout/', views.logout_view, name='logout'),
    path('rendezvous-medecin/', views.rendezvous_medecin, name='rendezvous_medecin'),
    path('consultations-medecin/', views.consultations_medecin, name='consultations_medecin'),
    path('medecin/rendezvous/<int:rdv_id>/diagnostic/', views.ajouter_diagnostic, name='ajouter_diagnostic'),
    path('consultation/<int:consultation_id>/ordonnance/', views.ajouter_ordonnance, name='ajouter_ordonnance'),
    path('consultation/<int:consultation_id>/ordonnance/', views.ajouter_ordonnance, name='ajouter_ordonnance'),
  
    # Ajouter un rendez-vous après une consultation
    path('consultation/<int:consultation_id>/ajouter-rdv/', views.ajouter_rdv_apres_consultation, name='ajouter_rdv_apres_consultation'),

    # Annuler un rendez-vous (avec contrôle 48h)
    path('rendezvous/<int:rdv_id>/annuler/', views.annuler_rendezvous, name='annuler_rendezvous'),
    path('patient/<int:patient_id>/antecedents/', views.voir_antecedents, name='voir_antecedents'),
    path('patients/<int:patient_id>/antecedents/ajouter/', views.ajouter_antecedent, name='ajouter_antecedent'),
 
    # ... tes autres URLs ...
]
