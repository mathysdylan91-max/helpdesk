1. Un ticket ne doit pas hériter de User car un ticket n’est pas un utilisateur ; il est seulement associé à un utilisateur.

2. Rendre User abstraite permet de regrouper les caractéristiques communes des utilisateurs tout en empêchant la création d’un utilisateur générique.

3. Une classe abstraite peut contenir des attributs et des méthodes implémentées, tandis qu’une interface définit principalement un contrat de comportement.

4. Une interface pour les notifications permet d’utiliser facilement différents moyens d’envoi (email, SMS, notification push, etc.).

5. Le polymorphisme permet d’utiliser plusieurs implémentations différentes de la même manière, ce qui facilite l’évolution de l’application.

6. Un service dépendant d’une interface est plus flexible, moins couplé et plus facile à tester qu’un service dépendant d’une classe concrète.

7. Une relation entre objets est préférable à l’héritage lorsqu’il existe une relation « a un » (has-a) plutôt qu’une relation « est un » (is-a).