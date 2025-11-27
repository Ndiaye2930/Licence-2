package services;

import entity.Bus;
import java.util.ArrayList;
import java.util.List;

public class BusService {
    private List<Bus> buses = new ArrayList<>();

    // Ajouter un bus
    public void addBus(Bus bus) {
        buses.add(bus);
    }

    // Trouver un bus par immatriculation
    public Bus findBusByImmatriculation(String immatriculation) {
        for (Bus bus : buses) {
            if (bus.getImmatriculation().equals(immatriculation)) {
                return bus;
            }
        }
        return null; // Aucun bus trouvé
    }

    // Lister tous les bus
    public List<Bus> getAllBuses() {
        return buses;
    }

    // Modifier un bus
    public boolean modifyBus(String immatriculation, String newType, int newKilometrage, int newNombrePlaces, boolean newEnCirculation) {
        Bus bus = findBusByImmatriculation(immatriculation);
        if (bus != null) {
            bus.setType(newType);
            bus.setKilometrage(newKilometrage);
            bus.setNombrePlaces(newNombrePlaces);
            bus.setEnCirculation(newEnCirculation);
            return true; // Modifications réussies
        }
        return false; // Le bus n'a pas été trouvé
    }

    // Supprimer un bus
    public boolean deleteBus(String immatriculation) {
        Bus bus = findBusByImmatriculation(immatriculation);
        if (bus != null) {
            buses.remove(bus);
            return true; // Suppression réussie
        }
        return false; // Le bus n'a pas été trouvé
    }
}
