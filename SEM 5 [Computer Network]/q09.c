// Simulate and Implement Stop and Wait Protocol for Noisy Channel.
#include <stdio.h>
int main() {
    int frames, i;
    char ack;

    printf("Enter number of frames: ");
    scanf("%d", &frames);

    for (i = 1; i <= frames; i++) {
        printf("\nSender: Sending Frame %d\n", i);

        printf("Was ACK received? (y/n): ");
        scanf(" %c", &ack);

        if (ack == 'y' || ack == 'Y') {
            printf("Receiver: Frame %d received successfully\n", i);
            printf("Sender: ACK received\n");
        } else {
            printf("Sender: ACK lost! Retransmitting Frame %d\n", i);
            i--;
        }
    }

    printf("\nAll frames sent successfully!\n");

    return 0;
}
