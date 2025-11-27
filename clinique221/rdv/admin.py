from django.contrib import admin
from django.contrib.auth.admin import UserAdmin
from .models import User
from .models import (
    Antecedent, Patient, Medecin, RendezVous,
    Consultation, Medicament, Ordonnance, OrdonnanceMedicament, Prestation
)
class CustomUserAdmin(UserAdmin):
    model = User
    list_display = ('username', 'email', 'role', 'is_active', 'is_staff')
    fieldsets = UserAdmin.fieldsets + (
        (None, {'fields': ('role', 'photo')}),
    )

admin.site.register(User, CustomUserAdmin)
admin.site.register(RendezVous)
admin.site.register(Consultation)
admin.site.register(Prestation)
admin.site.register(Medicament)
admin.site.register(Ordonnance)
admin.site.register(OrdonnanceMedicament)
admin.site.register(Patient)
admin.site.register(Medecin)
admin.site.register(Antecedent)