package services;

import entity.Station;
import java.util.ArrayList;
import java.util.List;

public class StationService {
    private List<Station> stations = new ArrayList<>();

    // Ajouter une station
    public void addStation(Station station) {
        stations.add(station);
    }

    // Trouver une station par numéro
    public Station findStationByNumero(int numero) {
        for (Station station : stations) {
            if (station.getNumero() == numero) {
                return station;
            }
        }
        return null; // Aucun station trouvé
    }

    // Lister toutes les stations
    public List<Station> getAllStations() {
        return stations;
    }

    // Modifier une station par numéro
    public boolean updateStation(int numero, String nouveauNom, String nouvelleAdresse) {
        Station station = findStationByNumero(numero);
        if (station != null) {
            station.setNom(nouveauNom);
            station.setAdresse(nouvelleAdresse);
            return true;
        }
        return false;
    }

    // Supprimer une station par numéro
    public boolean deleteStation(int numero) {
        Station station = findStationByNumero(numero);
        if (station != null) {
            stations.remove(station);
            return true;
        }
        return false;
    }
}
