package services;

import entity.User;
import java.util.ArrayList;
import java.util.List;

public class UserService {
    private List<User> users = new ArrayList<>();

    // Ajouter un utilisateur
    public void addUser(User user) {
        users.add(user);
    }

    // Trouver un utilisateur par email
    public User findUserByEmail(String email) {
        for (User user : users) {
            if (user.getEmail().equals(email)) {
                return user;
            }
        }
        return null; // Aucun utilisateur trouvé
    }

    // Lister tous les utilisateurs
    public List<User> getAllUsers() {
        return users;
    }
}
