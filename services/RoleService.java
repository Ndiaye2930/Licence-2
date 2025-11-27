package services;

import entity.Role;
import java.util.ArrayList;
import java.util.List;

public class RoleService {
    private List<Role> roles = new ArrayList<>();

    // Ajouter un rôle
    public void addRole(Role role) {
        roles.add(role);
    }

    // Lister tous les rôles
    public List<Role> getAllRoles() {
        return roles;
    }
}
