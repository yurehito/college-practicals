// Simulate and Implement Distance Vector Routing Algorithm.

#include <stdio.h>

#define INF 999

int main() {
    int cost[10][10], dist[10][10], n;
    int i, j, k, updated;

    printf("Enter number of routers: ");
    scanf("%d", &n);

    printf("Enter cost matrix (999 for no connection):\n");

    for (i = 0; i < n; i++) {
        for (j = 0; j < n; j++) {
            scanf("%d", &cost[i][j]);
            dist[i][j] = cost[i][j];
        }
    }

    do {
        updated = 0;

        for (i = 0; i < n; i++) {
            for (j = 0; j < n; j++) {
                for (k = 0; k < n; k++) {
                    if (dist[i][k] != INF &&
                        cost[k][j] != INF &&
                        dist[i][k] + cost[k][j] < dist[i][j]) {

                        dist[i][j] = dist[i][k] + cost[k][j];
                        updated = 1;
                    }
                }
            }
        }

    } while (updated);

    printf("\nFinal Distance Vector Table:\n");

    for (i = 0; i < n; i++) {
        printf("\nRouter %d:\n", i);

        for (j = 0; j < n; j++) {
            if (dist[i][j] == INF)
                printf("To Router %d = Unreachable\n", j);
            else
                printf("To Router %d = %d\n", j, dist[i][j]);
        }
    }

    return 0;
}
