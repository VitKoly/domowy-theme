import { render, screen } from '@testing-library/react';
import { ReadingTime } from './ReadingTime';

describe('ReadingTime', () => {
  it('shows minutes from word count', () => {
    render(<ReadingTime words={450} />);
    expect(screen.getByText('3 хв читання')).toBeInTheDocument();
  });
});
